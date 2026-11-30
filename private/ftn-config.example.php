<?php
/**
 * Configuración privada de fidelizatunegocio.es
 *
 * 1. Copia este archivo como  ftn-config.php
 * 2. Súbelo a la carpeta  private/  del dominio en Plesk
 *    (/var/www/vhosts/fidelizatunegocio.es/private/ftn-config.php),
 *    que está FUERA de httpdocs y no es accesible desde la web.
 * 3. Rellena las claves. Empieza con las de modo prueba (sk_test_...).
 */
return [
    // Claves de Stripe: Desarrolladores > Claves de API
    'stripe_secret_key'     => 'PON_AQUI_LA_CLAVE_SECRETA', // empieza por sk_test_ (pruebas) o sk_live_ (real)
    // Desarrolladores > Webhooks > tu endpoint > "Secreto de firma"
    'stripe_webhook_secret' => 'PON_AQUI_EL_SECRETO_DEL_WEBHOOK', // empieza por whsec_

    // Price ID de cada plan (Catálogo de productos > producto > precio mensual recurrente)
    'prices' => [
        'inicial'     => 'price_XXXXXXXXXXXXXXXX', // 9,90 €/mes
        'crecimiento' => 'price_XXXXXXXXXXXXXXXX', // 19,90 €/mes
        'expansion'   => 'price_XXXXXXXXXXXXXXXX', // 39,90 €/mes
        '360'         => 'price_XXXXXXXXXXXXXXXX', // 59,90 €/mes
    ],
    'plan_names' => [
        'inicial' => 'Inicial', 'crecimiento' => 'Crecimiento',
        'expansion' => 'Expansión', '360' => '360º',
    ],

    // IVA. Opción recomendada: precios SIN IVA en Stripe + un tipo impositivo "IVA 21 %"
    // (Catálogo de productos > Tasas de impuestos, no incluido en el precio). Pega aquí su ID.
    'tax_rate_id' => '', // txr_...

    // Alternativa: cálculo automático con Stripe Tax (tiene comisión). Deja tax_rate_id vacío si lo usas.
    'automatic_tax' => false,

    // URL pública de la web, sin barra final
    'site_url' => 'https://fidelizatunegocio.es',

    // Avisos internos de altas, bajas e impagos
    'admin_email' => 'info@fidelizatunegocio.es',
    // Remitente de los emails (debe ser un buzón o alias del dominio en Plesk)
    'from_email'  => 'web@fidelizatunegocio.es',
    'from_name'   => 'Fideliza tu Negocio',
    // Enviar email de bienvenida al cliente tras pagar
    'send_welcome' => true,
    'phone_text'   => '[600 000 000]',
    // Panel de la plataforma para las empresas
    'panel_url'    => 'https://app.fidelizatunegocio.es/empresa',
    // Enlace de inicio de sesión del portal de cliente de Stripe
    'portal_url'   => 'https://billing.stripe.com/p/login/XXXXXXXX',

    // Carpeta donde se guarda el registro de altas y eventos (fuera de httpdocs, con permisos de escritura)
    'data_dir' => __DIR__ . '/ftn-data',
];
