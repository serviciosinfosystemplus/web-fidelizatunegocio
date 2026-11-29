<?php
declare(strict_types=1);

date_default_timezone_set('Europe/Madrid');

if (!defined('FTN')) {
    http_response_code(403);
    exit;
}

/** Carga la configuración privada (fuera de httpdocs). */
function ftn_config(): array
{
    static $cfg = null;
    if ($cfg !== null) {
        return $cfg;
    }
    $candidates = array_filter([
        getenv('FTN_CONFIG') ?: null,
        // httpdocs/api/lib -> raíz del vhost -> private/
        dirname(__DIR__, 3) . '/private/ftn-config.php',
    ]);
    foreach ($candidates as $file) {
        if (is_file($file)) {
            $cfg = require $file;
            if (!is_dir($cfg['data_dir'])) {
                @mkdir($cfg['data_dir'], 0750, true);
            }
            return $cfg;
        }
    }
    error_log('[FTN] No se encuentra ftn-config.php');
    http_response_code(500);
    exit('Configuración no disponible');
}

/** Llamada a la API de Stripe con cURL (sin dependencias). */
function stripe_api(string $method, string $path, array $params = []): array
{
    $cfg = ftn_config();
    $url = rtrim($cfg['stripe_api_base'] ?? 'https://api.stripe.com/v1', '/') . '/' . ltrim($path, '/');
    $ch = curl_init();
    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_USERPWD        => $cfg['stripe_secret_key'] . ':',
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/x-www-form-urlencoded'],
    ];
    if ($method === 'GET') {
        if ($params) {
            $url .= '?' . http_build_query($params);
        }
    } else {
        $opts[CURLOPT_POST] = true;
        $opts[CURLOPT_POSTFIELDS] = http_build_query($params);
    }
    $opts[CURLOPT_URL] = $url;
    curl_setopt_array($ch, $opts);
    $body = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $err = curl_error($ch);
    curl_close($ch);

    if ($body === false) {
        throw new RuntimeException('Stripe sin respuesta: ' . $err);
    }
    $data = json_decode((string) $body, true);
    if ($status >= 400 || !is_array($data)) {
        $msg = $data['error']['message'] ?? ('HTTP ' . $status);
        throw new RuntimeException('Stripe: ' . $msg, $status);
    }
    return $data;
}

/** Verifica la firma de un webhook de Stripe (cabecera Stripe-Signature). */
function stripe_verify_signature(string $payload, string $header, string $secret, int $tolerance = 300): bool
{
    $timestamp = null;
    $signatures = [];
    foreach (explode(',', $header) as $part) {
        [$k, $v] = array_pad(explode('=', trim($part), 2), 2, '');
        if ($k === 't') {
            $timestamp = (int) $v;
        } elseif ($k === 'v1') {
            $signatures[] = $v;
        }
    }
    if (!$timestamp || !$signatures || abs(time() - $timestamp) > $tolerance) {
        return false;
    }
    $expected = hash_hmac('sha256', $timestamp . '.' . $payload, $secret);
    foreach ($signatures as $sig) {
        if (hash_equals($expected, $sig)) {
            return true;
        }
    }
    return false;
}

/** Añade una línea JSON a un archivo del directorio de datos. */
function ftn_log(string $file, array $row): void
{
    $cfg = ftn_config();
    $row = ['fecha' => date('c')] + $row;
    @file_put_contents(
        rtrim($cfg['data_dir'], '/') . '/' . $file,
        json_encode($row, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n",
        FILE_APPEND | LOCK_EX
    );
}

/** Límite sencillo de intentos por IP. */
function ftn_rate_limited(string $key, int $max, int $seconds): bool
{
    $cfg = ftn_config();
    $file = rtrim($cfg['data_dir'], '/') . '/ratelimit.json';
    $fp = @fopen($file, 'c+');
    if (!$fp) {
        return false;
    }
    flock($fp, LOCK_EX);
    $data = json_decode((string) stream_get_contents($fp), true) ?: [];
    $now = time();
    foreach ($data as $k => $hits) {
        $data[$k] = array_values(array_filter($hits, fn ($t) => $t > $now - $seconds));
        if (!$data[$k]) {
            unset($data[$k]);
        }
    }
    $hash = hash('sha256', $key);
    $limited = count($data[$hash] ?? []) >= $max;
    if (!$limited) {
        $data[$hash][] = $now;
    }
    ftruncate($fp, 0);
    rewind($fp);
    fwrite($fp, json_encode($data));
    flock($fp, LOCK_UN);
    fclose($fp);
    return $limited;
}

/** Envía un email de texto plano en UTF-8. */
function ftn_mail(string $to, string $subject, string $body, ?string $replyTo = null): bool
{
    $cfg = ftn_config();
    $from = sprintf('%s <%s>', mb_encode_mimeheader($cfg['from_name'], 'UTF-8'), $cfg['from_email']);
    $headers = [
        'From: ' . $from,
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: 8bit',
    ];
    if ($replyTo && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
        $headers[] = 'Reply-To: ' . $replyTo;
    }
    $ok = @mail($to, mb_encode_mimeheader($subject, 'UTF-8'), $body, implode("\r\n", $headers), '-f' . $cfg['from_email']);
    if (!$ok) {
        error_log('[FTN] Fallo al enviar email a ' . $to . ': ' . $subject);
    }
    return $ok;
}

function ftn_redirect(string $path): never
{
    $cfg = ftn_config();
    header('Location: ' . rtrim($cfg['site_url'], '/') . $path, true, 303);
    exit;
}

function ftn_clean(?string $v, int $max = 200): string
{
    $v = trim(preg_replace('/[\x00-\x1F\x7F]+/u', ' ', (string) $v) ?? '');
    return mb_substr($v, 0, $max);
}

function ftn_client_ip(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}
