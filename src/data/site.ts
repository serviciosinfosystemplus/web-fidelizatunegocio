// Datos generales de la web. Cambia aquí lo que esté entre [corchetes].
export const site = {
  nombre: 'Fideliza tu Negocio',
  dominio: 'fidelizatunegocio.es',
  url: 'https://fidelizatunegocio.es',
  email: 'info@fidelizatunegocio.es', // [revisar]
  telefono: '[600 000 000]', // [revisar] formato visible
  telefonoHref: '+34600000000', // [revisar] formato enlace tel:
  whatsapp: '34600000000', // [revisar] número para wa.me, sin + ni espacios
  zona: 'Mesa de Ocaña, Aranjuez, sur de Madrid y comarca',
  // Titular legal de la web (aviso legal / privacidad)
  titular: {
    nombre: 'InfosystemPlus', // [revisar] razón social completa
    nif: '[NIF]',
    direccion: '[Dirección], 45300 Ocaña (Toledo)',
    registro: '', // p. ej. "Inscrita en el Registro Mercantil de Toledo, tomo..., folio..." (si es sociedad)
  },
  // Enlace de inicio de sesión del portal de cliente de Stripe
  // (Stripe > Configuración > Facturación > Portal de clientes > "Enlace de inicio de sesión")
  portalStripe: 'https://billing.stripe.com/p/login/XXXXXXXX', // [revisar]
  // Panel de la plataforma para las empresas clientes
  panelUrl: 'https://app.fidelizatunegocio.es/empresa',
  horario: 'L–V 10:00–14:00 y 17:00–20:30 · Sáb 10:30–14:00',
};
