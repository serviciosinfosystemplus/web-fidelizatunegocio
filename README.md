# fidelizatunegocio.es

Web de **Fideliza tu Negocio** en Astro, con alta de negocios y suscripción mensual con **Stripe Checkout**. El backend es PHP sin dependencias, pensado para Plesk.

## Cómo funciona el alta

1. El negocio elige plan y rellena el formulario en `/alta/`.
2. `api/checkout.php` valida los datos, crea o actualiza el **cliente en Stripe** (razón social, dirección, teléfono y NIF para las facturas) y lo redirige a Stripe Checkout.
3. Paga con tarjeta y vuelve a `/gracias/`.
4. Stripe avisa a `api/webhook.php`, que te envía un **email con todos los datos del alta** y un email de bienvenida al cliente.
5. Bajas, cambios de plan e impagos también te llegan por email.
6. El cliente gestiona su suscripción (facturas, tarjeta, plan, baja) desde el **portal de cliente de Stripe**.

Todo queda además registrado en `private/ftn-data/altas.jsonl`.

## Relación con la plataforma

Esta es solo la web comercial. La plataforma de fidelización (paneles, club y tarjetas) es otra aplicación, en el repositorio `app-fidelizatunegocio`, publicada en `app.fidelizatunegocio.es`.

Las dos se comunican solo a través de Stripe: en Stripe hay **dos webhooks**, uno para esta web (`/api/webhook.php`, avisos por email) y otro para la plataforma (`app.fidelizatunegocio.es/stripe/webhook`, crea la cuenta de la empresa). Los metadatos del pago (`plan`, `negocio`, `nif`, `contacto`, `telefono`, `sector`, `web`) los usan las dos.

Los identificadores de plan (`inicial`, `crecimiento`, `expansion`, `360`) deben ser los mismos aquí (`src/data/planes.ts` y `prices` en `ftn-config.php`) y en la plataforma.

## Estructura

```
src/data/site.ts         ← teléfono, email, WhatsApp, datos legales, enlace del portal
src/data/planes.ts       ← planes, precios y características que se muestran
src/pages/               ← inicio, alta, gracias, páginas legales
public/api/checkout.php  ← crea el pago en Stripe
public/api/webhook.php   ← recibe los avisos de Stripe
public/api/lib/          ← funciones comunes (no accesible desde la web)
private/ftn-config.example.php ← plantilla de la configuración con las claves
```

## 1. Configurar Stripe (primero en modo prueba)

1. **Productos**: Catálogo de productos → crea un producto por plan (Inicial, Crecimiento, Expansión, 360º) con un **precio recurrente mensual** en EUR (9,90 / 19,90 / 39,90 / 59,90). Copia cada `price_...`.
   - IVA: crea los precios **sin IVA** (en "Incluir impuestos en el precio" elige **No**). Después, en *Catálogo de productos → Tasas de impuestos*, crea "IVA 21 %" (España, **no incluido** en el precio) y pega su ID (`txr_...`) en `tax_rate_id` de `ftn-config.php`. Stripe sumará el IVA en cada factura y lo mostrará desglosado.
2. **Portal de cliente**: Configuración → Facturación → Portal de clientes. Activa cancelar suscripción (al final del periodo), cambiar de plan (añade los 4 productos), actualizar método de pago y ver facturas. Activa el **enlace de inicio de sesión** y cópialo.
3. **Webhook**: Desarrolladores → Webhooks → Añadir endpoint `https://fidelizatunegocio.es/api/webhook.php` con los eventos:
   `checkout.session.completed`, `customer.subscription.updated`, `customer.subscription.deleted`, `invoice.payment_failed`. Copia el secreto `whsec_...`.
4. **Emails de Stripe**: Configuración → Emails de clientes → activa recibos de pago y avisos de pago fallido.
5. **Datos fiscales**: Configuración → Datos de la empresa (razón social, NIF, dirección) para que salgan en las facturas.

## 2. Configurar la web

Edita `src/data/site.ts` (todo lo marcado con `[revisar]`): teléfono, WhatsApp, email, titular legal y NIF, enlace del portal de Stripe.

## 3. Compilar

```bash
npm install
npm run build     # genera la carpeta dist/
```

## 4. Subir a Plesk

Requisitos: PHP ≥ 8.1 con cURL y mbstring (estándar en Plesk).

1. Sube **el contenido de `dist/`** a `httpdocs/` (incluye `.htaccess` y la carpeta `api/`).
2. Copia `private/ftn-config.example.php` como **`ftn-config.php`** en la carpeta `private/` del dominio
   (`/var/www/vhosts/fidelizatunegocio.es/private/ftn-config.php`, fuera de `httpdocs`) y rellena las claves, los `price_...` y los emails.
3. Crea en Plesk el buzón o alias `web@fidelizatunegocio.es` (remitente de los emails). Revisa que el dominio tenga SPF/DKIM activados para que no lleguen a spam.
4. Activa el certificado SSL (Let's Encrypt). El `.htaccess` fuerza HTTPS y quita el `www`.
5. Haz una compra de prueba con la tarjeta `4242 4242 4242 4242` (cualquier fecha futura y CVC) y comprueba que te llega el email.
6. Cuando todo funcione, cambia a las **claves live**, crea los productos y el webhook en modo live y actualiza `ftn-config.php`.

> La web antigua en WordPress: haz copia antes de sustituir `httpdocs`.

## Probar el webhook en local (opcional)

Con la CLI de Stripe: `stripe listen --forward-to localhost:8000/api/webhook.php` y `stripe trigger checkout.session.completed`.
