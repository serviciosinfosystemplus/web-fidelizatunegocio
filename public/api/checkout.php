<?php
/**
 * Recibe el formulario de alta, crea/actualiza el cliente en Stripe
 * y redirige a Stripe Checkout para pagar la suscripción mensual.
 */
declare(strict_types=1);
define('FTN', true);
require __DIR__ . '/lib/bootstrap.php';

header('X-Robots-Tag: noindex');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    ftn_redirect('/alta/');
}

$cfg = ftn_config();
$plan = ftn_clean($_POST['plan'] ?? '', 20);
$planQ = '&plan=' . rawurlencode($plan);

// Trampa anti-bots: si se rellena el campo oculto, fingimos éxito sin hacer nada
if (!empty($_POST['empresa_web'])) {
    ftn_redirect('/gracias/');
}

if (ftn_rate_limited('checkout:' . ftn_client_ip(), 8, 600)) {
    ftn_redirect('/alta/?error=limite' . $planQ);
}

if (!isset($cfg['prices'][$plan])) {
    ftn_redirect('/alta/?error=plan');
}

$d = [
    'negocio'     => ftn_clean($_POST['negocio'] ?? '', 120),
    'sector'      => ftn_clean($_POST['sector'] ?? '', 60),
    'razon'       => ftn_clean($_POST['razon'] ?? '', 160),
    'nif'         => strtoupper(preg_replace('/[\s\-.]/', '', ftn_clean($_POST['nif'] ?? '', 14))),
    'direccion'   => ftn_clean($_POST['direccion'] ?? '', 200),
    'cp'          => ftn_clean($_POST['cp'] ?? '', 5),
    'poblacion'   => ftn_clean($_POST['poblacion'] ?? '', 100),
    'provincia'   => ftn_clean($_POST['provincia'] ?? '', 60),
    'web'         => ftn_clean($_POST['web'] ?? '', 250),
    'contacto'    => ftn_clean($_POST['contacto'] ?? '', 120),
    'email'       => strtolower(ftn_clean($_POST['email'] ?? '', 160)),
    'telefono'    => ftn_clean($_POST['telefono'] ?? '', 20),
    'comentarios' => ftn_clean($_POST['comentarios'] ?? '', 480),
    'comunicaciones' => !empty($_POST['comunicaciones']) ? 'si' : 'no',
    // El formulario lo manda; si no (navegador que bloquea el almacenamiento), la cookie.
    'partner'     => strtoupper(ftn_clean(($_POST['partner'] ?? '') !== '' ? $_POST['partner'] : ($_COOKIE['ftn_partner'] ?? ''), 20)),
];
if (!preg_match('/^[A-Z0-9]{2,20}$/', $d['partner'])) {
    $d['partner'] = '';
}

$valid = $d['negocio'] !== '' && $d['sector'] !== '' && $d['razon'] !== ''
    && preg_match('/^[A-Z0-9]{8,10}$/', $d['nif'])
    && $d['direccion'] !== '' && preg_match('/^\d{5}$/', $d['cp'])
    && $d['poblacion'] !== '' && $d['provincia'] !== '' && $d['contacto'] !== ''
    && filter_var($d['email'], FILTER_VALIDATE_EMAIL)
    && preg_match('/^[0-9 +]{9,20}$/', $d['telefono'])
    && !empty($_POST['acepto'])
    && !empty($_POST['profesional']);

if (!$valid) {
    ftn_redirect('/alta/?error=datos' . $planQ);
}

$ref = 'FTN-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
$metadata = [
    'ref'         => $ref,
    'plan'        => $plan,
    'negocio'     => $d['negocio'],
    'razon'       => $d['razon'],
    'sector'      => $d['sector'],
    'direccion'   => $d['direccion'],
    'cp'          => $d['cp'],
    'poblacion'   => $d['poblacion'],
    'provincia'   => $d['provincia'],
    'email'       => $d['email'],
    'nif'         => $d['nif'],
    'contacto'    => $d['contacto'],
    'telefono'    => $d['telefono'],
    'web'         => $d['web'],
    'comentarios' => $d['comentarios'],
    'comunicaciones' => $d['comunicaciones'],
    'partner'     => $d['partner'],
    'acepta_condiciones' => date('c'),
    'declara_profesional' => 'si',
    'version_condiciones' => '2026-12',
];

try {
    $customerData = [
        'name'     => $d['razon'],
        'email'    => $d['email'],
        'phone'    => $d['telefono'],
        'address'  => [
            'line1'       => $d['direccion'],
            'postal_code' => $d['cp'],
            'city'        => $d['poblacion'],
            'state'       => $d['provincia'],
            'country'     => 'ES',
        ],
        'preferred_locales' => ['es'],
        'metadata' => $metadata,
    ];

    // Reutilizar el cliente si ya existe con ese email (evita duplicados al reintentar)
    $found = stripe_api('GET', 'customers', ['email' => $d['email'], 'limit' => 1]);
    if (!empty($found['data'][0]['id'])) {
        $customerId = $found['data'][0]['id'];
        stripe_api('POST', 'customers/' . $customerId, $customerData);
    } else {
        $customerId = stripe_api('POST', 'customers', $customerData)['id'];
        // NIF/CIF en las facturas. Si Stripe rechaza el formato, seguimos igualmente.
        try {
            stripe_api('POST', 'customers/' . $customerId . '/tax_ids', ['type' => 'es_cif', 'value' => $d['nif']]);
        } catch (Throwable $e) {
            error_log('[FTN] tax_id no añadido (' . $d['nif'] . '): ' . $e->getMessage());
        }
    }

    // Código promocional del enlace (?codigo=...): se aplica directamente.
    // Sin código, Stripe deja escribirlo en la pantalla de pago.
    $discount = null;
    $codigo = strtoupper(ftn_clean($_POST['codigo'] ?? '', 40));
    if ($codigo !== '' && preg_match('/^[A-Z0-9_-]{3,40}$/', $codigo)) {
        $promo = stripe_api('GET', 'promotion_codes', ['code' => $codigo, 'active' => 'true', 'limit' => 1]);
        if (empty($promo['data'][0]['id'])) {
            ftn_redirect('/alta/?error=codigo' . $planQ);
        }
        $discount = $promo['data'][0]['id'];
        $metadata['codigo_promocional'] = $codigo;
    }

    $site = rtrim($cfg['site_url'], '/');
    $session = stripe_api('POST', 'checkout/sessions', array_filter([
        'mode'                => 'subscription',
        'customer'            => $customerId,
        'client_reference_id' => $ref,
        'line_items'          => [array_filter([
            'price'     => $cfg['prices'][$plan],
            'quantity'  => 1,
            // IVA en la línea: así se ve en la pantalla de pago y pasa a la suscripción
            'tax_rates' => !empty($cfg['tax_rate_id']) ? [$cfg['tax_rate_id']] : null,
        ])],
        'locale'              => 'es',
        // Stripe no admite a la vez un descuento aplicado y el campo para escribir códigos.
        'allow_promotion_codes' => $discount ? null : 'true',
        'discounts'           => $discount ? [['promotion_code' => $discount]] : null,
        'automatic_tax'       => ['enabled' => $cfg['automatic_tax'] ? 'true' : 'false'],
        'customer_update'     => ['address' => 'auto', 'name' => 'auto'],
        'metadata'            => $metadata,
        'subscription_data'   => array_filter([
            'metadata' => $metadata,
            // IVA: tipo impositivo de Stripe (txr_...) que se suma al precio en cada factura
            'default_tax_rates' => !empty($cfg['tax_rate_id']) ? [$cfg['tax_rate_id']] : null,
        ]),
        'custom_text'         => [
            'submit' => ['message' => 'Suscripción mensual sin permanencia. Puedes cancelarla cuando quieras desde el portal de cliente.'],
        ],
        'success_url' => $site . '/gracias/?session_id={CHECKOUT_SESSION_ID}',
        'cancel_url'  => $site . '/alta/?cancelado=1' . $planQ . ($discount ? '&codigo=' . rawurlencode($codigo) : ''),
    ], fn ($v) => $v !== null));

    ftn_log('altas.jsonl', [
        'estado'   => 'pendiente_pago',
        'session'  => $session['id'],
        'customer' => $customerId,
        'email'    => $d['email'],
        'razon'    => $d['razon'],
        'direccion' => "{$d['direccion']}, {$d['cp']} {$d['poblacion']} ({$d['provincia']})",
    ] + $metadata);

    header('Location: ' . $session['url'], true, 303);
    exit;
} catch (Throwable $e) {
    error_log('[FTN] Error en checkout: ' . $e->getMessage());
    ftn_redirect('/alta/?error=stripe' . $planQ);
}
