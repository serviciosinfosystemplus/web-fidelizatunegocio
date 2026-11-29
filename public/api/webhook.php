<?php
/**
 * Webhook de Stripe. Configúralo en Stripe con la URL
 *   https://fidelizatunegocio.es/api/webhook.php
 * y estos eventos:
 *   checkout.session.completed, customer.subscription.updated,
 *   customer.subscription.deleted, invoice.payment_failed
 */
declare(strict_types=1);
define('FTN', true);
require __DIR__ . '/lib/bootstrap.php';

$cfg = ftn_config();
$payload = (string) file_get_contents('php://input');
$sig = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';

if (!stripe_verify_signature($payload, $sig, $cfg['stripe_webhook_secret'])) {
    http_response_code(400);
    exit('Firma no válida');
}

$event = json_decode($payload, true);
if (!is_array($event) || empty($event['id'])) {
    http_response_code(400);
    exit('Evento no válido');
}

// Idempotencia: Stripe puede reenviar el mismo evento
$seenFile = rtrim($cfg['data_dir'], '/') . '/eventos_procesados.txt';
$seen = is_file($seenFile) ? file($seenFile, FILE_IGNORE_NEW_LINES) : [];
if (in_array($event['id'], $seen, true)) {
    http_response_code(200);
    exit('Ya procesado');
}

$obj = $event['data']['object'] ?? [];
$planNames = $cfg['plan_names'];
$priceToPlan = array_flip($cfg['prices']);
$dash = 'https://dashboard.stripe.com/' . (str_starts_with($cfg['stripe_secret_key'], 'sk_test_') ? 'test/' : '');

/** Nombre del plan a partir de la suscripción. */
$planFromSub = function (array $sub) use ($priceToPlan, $planNames): string {
    $priceId = $sub['items']['data'][0]['price']['id'] ?? '';
    $key = $priceToPlan[$priceId] ?? ($sub['metadata']['plan'] ?? '');
    return $planNames[$key] ?? ($key ?: 'desconocido');
};

try {
    switch ($event['type']) {
        case 'checkout.session.completed':
            if (($obj['mode'] ?? '') !== 'subscription') {
                break;
            }
            $m = $obj['metadata'] ?? [];
            $email = $obj['customer_details']['email'] ?? '';
            $razon = $obj['customer_details']['name'] ?? '';
            $addr = $obj['customer_details']['address'] ?? [];
            $plan = $planNames[$m['plan'] ?? ''] ?? ($m['plan'] ?? '');
            $total = isset($obj['amount_total']) ? number_format($obj['amount_total'] / 100, 2, ',', '.') . ' €' : '';

            ftn_log('altas.jsonl', [
                'estado' => 'pagado', 'session' => $obj['id'], 'customer' => $obj['customer'] ?? '',
                'subscription' => $obj['subscription'] ?? '', 'ref' => $m['ref'] ?? '', 'email' => $email,
            ]);

            $body = "Nueva alta pagada en fidelizatunegocio.es\n\n"
                . "Referencia: " . ($m['ref'] ?? '-') . "\n"
                . "Plan: {$plan}  (primer cobro: {$total})\n\n"
                . "NEGOCIO\n"
                . "Nombre comercial: " . ($m['negocio'] ?? '') . "\n"
                . "Razón social: {$razon}\n"
                . "CIF/NIF: " . ($m['nif'] ?? '') . "\n"
                . "Sector: " . ($m['sector'] ?? '') . "\n"
                . "Dirección: " . trim(($addr['line1'] ?? '') . ', ' . ($addr['postal_code'] ?? '') . ' ' . ($addr['city'] ?? '') . ' (' . ($addr['state'] ?? '') . ')') . "\n"
                . "Web / Google: " . ($m['web'] ?? '') . "\n\n"
                . "CONTACTO\n"
                . "Nombre: " . ($m['contacto'] ?? '') . "\n"
                . "Email: {$email}\n"
                . "Teléfono: " . ($m['telefono'] ?? '') . "\n"
                . "Acepta comunicaciones: " . ($m['comunicaciones'] ?? 'no') . "\n\n"
                . "Comentarios:\n" . ($m['comentarios'] ?? '') . "\n\n"
                . "Ver cliente en Stripe: {$dash}customers/" . ($obj['customer'] ?? '') . "\n\n"
                . "→ La plataforma (app.fidelizatunegocio.es) crea su cuenta automáticamente. Siguiente paso: llamar al cliente para ayudarle a configurar su club.\n";
            ftn_mail($cfg['admin_email'], "✅ Nueva alta: " . ($m['negocio'] ?? $razon) . " · plan {$plan}", $body, $email);

            if (!empty($cfg['send_welcome']) && $email) {
                $nombre = $m['contacto'] ?? '';
                $welcome = "Hola {$nombre}:\n\n"
                    . "¡Bienvenido a Fideliza tu Negocio! Hemos recibido el alta de " . ($m['negocio'] ?? 'tu negocio') . " en el plan {$plan}.\n\n"
                    . "En unos minutos recibirás otro email para crear tu contraseña y entrar en tu panel:\n"
                    . ($cfg['panel_url'] ?? 'https://app.fidelizatunegocio.es/empresa') . "\n\n"
                    . "Además, en las próximas 24–48 horas laborables te llamaremos por si quieres que configuremos el club contigo.\n\n"
                    . "Tu suscripción es mensual y sin permanencia. Puedes descargar tus facturas, cambiar la tarjeta, cambiar de plan o darte de baja cuando quieras desde el portal de cliente:\n"
                    . $cfg['portal_url'] . "\n\n"
                    . "Si necesitas cualquier cosa, responde a este email o llámanos al " . $cfg['phone_text'] . ".\n\n"
                    . "Un saludo,\nEl equipo de Fideliza tu Negocio\n" . $cfg['site_url'] . "\n";
                ftn_mail($email, 'Bienvenido a Fideliza tu Negocio', $welcome, $cfg['admin_email']);
            }
            break;

        case 'customer.subscription.updated':
            $prev = $event['data']['previous_attributes'] ?? [];
            $m = $obj['metadata'] ?? [];
            $who = ($m['negocio'] ?? '') . ' (' . ($obj['customer'] ?? '') . ')';
            if (array_key_exists('cancel_at_period_end', $prev) || array_key_exists('cancel_at', $prev)) {
                $cancelling = !empty($obj['cancel_at_period_end']) || !empty($obj['cancel_at']);
                if ($cancelling) {
                    $fin = date('d/m/Y', (int) ($obj['cancel_at'] ?? $obj['items']['data'][0]['current_period_end'] ?? $obj['current_period_end'] ?? time()));
                    ftn_mail($cfg['admin_email'], "⚠️ Baja programada: {$who}", "El cliente {$who} ha solicitado la baja. Seguirá activo hasta el {$fin}.\n\n{$dash}customers/" . $obj['customer'] . "\n");
                } else {
                    ftn_mail($cfg['admin_email'], "↩️ Baja anulada: {$who}", "El cliente {$who} ha reactivado su suscripción.\n\n{$dash}customers/" . $obj['customer'] . "\n");
                }
            }
            if (array_key_exists('items', $prev)) {
                $nuevo = $planFromSub($obj);
                ftn_mail($cfg['admin_email'], "🔁 Cambio de plan: {$who} → {$nuevo}", "El cliente {$who} ha cambiado al plan {$nuevo}. La plataforma aplica el nuevo plan automáticamente.\n\n{$dash}customers/" . $obj['customer'] . "\n");
                ftn_log('altas.jsonl', ['estado' => 'cambio_plan', 'subscription' => $obj['id'], 'plan' => $nuevo]);
            }
            break;

        case 'customer.subscription.deleted':
            $m = $obj['metadata'] ?? [];
            $who = ($m['negocio'] ?? '') . ' (' . ($obj['customer'] ?? '') . ')';
            ftn_log('altas.jsonl', ['estado' => 'baja', 'subscription' => $obj['id'], 'customer' => $obj['customer'] ?? '']);
            ftn_mail($cfg['admin_email'], "❌ Baja efectiva: {$who}", "La suscripción de {$who} (plan " . $planFromSub($obj) . ") ha finalizado. La plataforma conservará sus datos 30 días y después los borrará.\n\n{$dash}customers/" . $obj['customer'] . "\n");
            break;

        case 'invoice.payment_failed':
            $email = $obj['customer_email'] ?? '';
            $importe = number_format(($obj['amount_due'] ?? 0) / 100, 2, ',', '.') . ' €';
            ftn_mail($cfg['admin_email'], "💳 Pago fallido: {$email}", "No se ha podido cobrar la factura de {$importe} a {$email}. Stripe reintentará el cobro automáticamente.\n\nFactura: " . ($obj['hosted_invoice_url'] ?? '') . "\n{$dash}customers/" . ($obj['customer'] ?? '') . "\n");
            break;
    }

    file_put_contents($seenFile, $event['id'] . "\n", FILE_APPEND | LOCK_EX);
    http_response_code(200);
    echo 'ok';
} catch (Throwable $e) {
    error_log('[FTN] Error en webhook ' . $event['type'] . ': ' . $e->getMessage());
    http_response_code(500); // Stripe reintentará
    echo 'error';
}
