// Planes que se venden. El "id" debe coincidir con las claves de "prices"
// en el config.php privado del servidor (ahí van los Price ID de Stripe).
export type Plan = {
  id: 'inicial' | 'crecimiento' | 'expansion' | '360';
  nombre: string;
  precio: string; // texto mostrado
  miembros: string;
  resumen: string;
  incluye: string[];
  destacado?: boolean;
};

// Texto que acompaña al precio. Debe coincidir con cómo están creados los precios en Stripe.
export const notaPrecio = 'IVA no incluido · pago mensual · sin permanencia';

export const planes: Plan[] = [
  {
    id: 'inicial',
    nombre: 'Inicial',
    precio: '9,90',
    miembros: 'Club VIP de hasta 50 clientes',
    resumen: 'Para empezar a premiar a tus clientes de siempre.',
    incluye: ['Club VIP hasta 50 miembros', 'Regalo de bienvenida', 'Regalo de cumpleaños'],
  },
  {
    id: 'crecimiento',
    nombre: 'Crecimiento',
    precio: '19,90',
    miembros: 'Club VIP de hasta 100 clientes',
    resumen: 'Tus clientes te traen clientes nuevos y más reseñas.',
    incluye: [
      'Todo lo del plan Inicial',
      'Club VIP hasta 100 miembros',
      'Captación de clientes nuevos',
      'Más reseñas en Google',
    ],
    destacado: true,
  },
  {
    id: 'expansion',
    nombre: 'Expansión',
    precio: '39,90',
    miembros: 'Club VIP ilimitado',
    resumen: 'Campañas de ventas sobre tu propia base de datos.',
    incluye: [
      'Todo lo del plan Crecimiento',
      'Miembros ilimitados',
      'Campañas de ventas',
      'Base de datos de clientes',
    ],
  },
  {
    id: '360',
    nombre: '360º',
    precio: '59,90',
    miembros: 'Club VIP ilimitado + tienda online',
    resumen: 'Fidelización en tienda física y online, conectadas.',
    incluye: [
      'Todo lo del plan Expansión',
      'Miembros ilimitados',
      'Integración con tu tienda online',
    ],
  },
];
