// Páginas por sector y la página local. Cada una apunta a una búsqueda concreta
// ("programa de fidelización para peluquerías", "fidelizar clientes cafetería"…).
export type Sector = {
  slug: string; // URL: /{slug}/
  emoji: string;
  nombre: string; // nombre corto (menús, tarjetas)
  ejemplos: string; // línea corta para la home
  title: string; // <title>, sin la marca (se añade sola)
  description: string; // meta description (≈150 caracteres)
  h1: string;
  intro: string;
  problema: string;
  usos: { t: string; d: string }[];
  regalos: string[]; // ideas de regalo de bienvenida / cumpleaños
  plan: 'inicial' | 'crecimiento' | 'expansion' | '360';
  planPorque: string;
  faqs: { q: string; a: string }[];
};

export const sectores: Sector[] = [
  {
    slug: 'fidelizacion-peluquerias-estetica',
    emoji: '✂️',
    nombre: 'Peluquerías y estética',
    ejemplos: 'Peluquerías, barberías, centros de estética, uñas y pestañas.',
    title: 'Programa de fidelización para peluquerías, barberías y estética',
    description:
      'Fideliza a las clientas de tu peluquería o centro de estética: club VIP, regalo de cumpleaños, recomendaciones y reseñas en Google. Desde 9,90 €/mes.',
    h1: 'Fidelización de clientes para peluquerías, barberías y centros de estética.',
    intro:
      'En una peluquería o un centro de estética la clienta vuelve cada pocas semanas… o se va a probar al salón de al lado. Con un club VIP propio le das un motivo para seguir contigo y para recomendarte a sus amigas.',
    problema:
      'La tarjeta de sellos de cartón se pierde, nadie recuerda el cumpleaños de cada clienta y las reseñas en Google llegan con cuentagotas. Todo eso lo hace el sistema por ti.',
    usos: [
      { t: 'Regalo de bienvenida', d: 'Al apuntarse al club recibe un detalle para su próxima visita, por ejemplo un tratamiento de hidratación o un descuento en el color.' },
      { t: 'Cumpleaños que se convierten en citas', d: 'Unos días antes de su cumpleaños le llega un aviso y, el día, su regalo. Es uno de los momentos en que más se reserva.' },
      { t: 'Clientas que traen clientas', d: 'Cada miembro tiene su enlace para invitar a amigas. Las dos reciben un premio cuando la amiga se une.' },
      { t: 'Más reseñas en Google', d: 'Tras la visita le pedimos su opinión. Las buenas se dirigen a tu ficha de Google; las mejorables te llegan a ti en privado.' },
    ],
    regalos: ['Hidratación o tratamiento capilar', 'Diseño de cejas', '10 % en el siguiente color', 'Manicura exprés'],
    plan: 'crecimiento',
    planPorque: 'Incluye la captación por recomendación y las reseñas en Google, que es donde una peluquería gana más clientas nuevas.',
    faqs: [
      { q: '¿Sustituye a la tarjeta de sellos de papel?', a: 'Sí. Cada clienta tiene su tarjeta digital en el móvil, con su código QR. No hace falta que descargue ninguna aplicación ni que lleve nada encima.' },
      { q: '¿Funciona junto a mi programa de citas?', a: 'Sí. Es independiente de la agenda que uses: el club se encarga de bienvenidas, cumpleaños, recomendaciones y reseñas, y tú sigues reservando como siempre.' },
      { q: '¿Cuántas clientas puedo tener en el club?', a: 'Hasta 50 en el plan Inicial, hasta 100 en Crecimiento y sin límite a partir del plan Expansión. Puedes cambiar de plan cuando lo necesites.' },
    ],
  },
  {
    slug: 'fidelizacion-bares-cafeterias-restaurantes',
    emoji: '☕',
    nombre: 'Bares, cafeterías y restaurantes',
    ejemplos: 'Clientes de diario que valoran un detalle por volver.',
    title: 'Fidelizar clientes en bares, cafeterías y restaurantes',
    description:
      'Club VIP digital para tu bar, cafetería o restaurante: invitación de bienvenida, regalo de cumpleaños, clientes por recomendación y reseñas. Sin app.',
    h1: 'Un club de clientes para tu bar, cafetería o restaurante.',
    intro:
      'Tus clientes de diario son lo que sostiene el local. Un club VIP con un detalle de bienvenida y otro por su cumpleaños hace que el café de mañana se lo tomen contigo, y que la cena de cumpleaños la celebren en tu restaurante.',
    problema:
      'En hostelería la competencia está a pocos metros y las reseñas pesan mucho a la hora de elegir dónde comer. El sistema te ayuda a conseguir más opiniones reales y a que los clientes de siempre se sientan reconocidos.',
    usos: [
      { t: 'Invitación de bienvenida', d: 'Un café, un postre o una caña por apuntarse al club. Pequeño para ti, un motivo claro para volver.' },
      { t: 'Celebraciones de cumpleaños', d: 'El aviso llega antes de la fecha, justo cuando están pensando dónde celebrarlo con la familia o los amigos.' },
      { t: 'Recomendaciones entre amigos', d: 'Cada cliente puede invitar a otros con su enlace y los dos ganan un premio.' },
      { t: 'Reseñas en Google y campañas', d: 'Más opiniones en tu ficha de Google y, en los planes superiores, campañas para llenar los días flojos.' },
    ],
    regalos: ['Café o desayuno', 'Postre de la casa', 'Caña y tapa', 'Botella de vino en la cena de cumpleaños'],
    plan: 'expansion',
    planPorque: 'En hostelería suele haber muchos clientes: el plan Expansión no tiene límite de miembros y añade las campañas para los días flojos.',
    faqs: [
      { q: '¿Mis clientes tienen que descargar una app?', a: 'No. Se apuntan escaneando el QR del cartel de tu local y reciben su tarjeta digital por email. La enseñan en el móvil y listo.' },
      { q: '¿Cómo se apuntan los clientes?', a: 'Te damos un cartel con tu código QR para la barra, las mesas o el escaparate. Lo puedes imprimir en varios tamaños y diseños desde tu panel.' },
      { q: '¿Me sirve si tengo una terraza de verano o un local de temporada?', a: 'Sí. No hay permanencia: puedes darte de baja al final de la temporada y volver cuando abras.' },
    ],
  },
  {
    slug: 'fidelizacion-comercio-local-tiendas',
    emoji: '🛍️',
    nombre: 'Comercio local y tiendas',
    ejemplos: 'Moda, calzado, regalo, papelería, ferretería, informática…',
    title: 'Programa de fidelización para tiendas y comercio local',
    description:
      'Haz que tus clientes vuelvan a tu tienda y no a la de enfrente: club VIP, regalos de bienvenida y cumpleaños, campañas y tienda online. Sin permanencia.',
    h1: 'Programa de fidelización para tiendas y comercio de barrio.',
    intro:
      'Tus clientes te conocen y confían en ti, pero las grandes superficies y las compras por internet les tientan cada día. Un club de clientes propio te pone al nivel de las grandes marcas sin perder el trato cercano.',
    problema:
      'El cliente de comercio local compra de vez en cuando. Si no tiene un motivo para acordarse de ti, la próxima compra la hace donde le pille. El club le recuerda que existes en los momentos que importan.',
    usos: [
      { t: 'Bienvenida y cumpleaños', d: 'Un descuento o un detalle al apuntarse y otro por su cumpleaños, enviados de forma automática.' },
      { t: 'Tu propia base de datos', d: 'Sabes quiénes son tus clientes, cuándo vinieron por última vez y puedes exportar la lista cuando quieras.' },
      { t: 'Campañas para dar salida al stock', d: 'Rebajas, fin de temporada, Navidad o la vuelta al cole: avisa a los miembros del club con un par de clics.' },
      { t: 'Tienda física y online', d: 'Con el plan 360º, el club también funciona con las compras de tu tienda online.' },
    ],
    regalos: ['10 % en la próxima compra', 'Envoltorio de regalo gratis', 'Detalle sorpresa', 'Vale de 5 € en compras de más de 30 €'],
    plan: 'expansion',
    planPorque: 'Las campañas de ventas y la base de datos de clientes son las herramientas que más rinden en una tienda.',
    faqs: [
      { q: '¿Necesito un TPV o un programa concreto?', a: 'No. El club funciona aparte de tu caja: tú o tu dependiente registráis las visitas desde el móvil o el ordenador.' },
      { q: '¿Y si también vendo por internet?', a: 'El plan 360º conecta el club con tu tienda online para que el cliente sea el mismo en los dos canales.' },
      { q: '¿Los datos de mis clientes son míos?', a: 'Sí. Puedes descargar la lista de tus clientes en cualquier momento. Nosotros solo la tratamos para dar el servicio, según la normativa de protección de datos.' },
    ],
  },
  {
    slug: 'fidelizacion-alimentacion',
    emoji: '🥖',
    nombre: 'Alimentación',
    ejemplos: 'Panaderías, fruterías, carnicerías, herbolarios.',
    title: 'Fidelización para panaderías, fruterías, carnicerías y alimentación',
    description:
      'Premia a tus clientes de cada día en tu panadería, frutería o carnicería: club VIP, regalo de cumpleaños y clientes nuevos por recomendación.',
    h1: 'Fidelización para tiendas de alimentación de barrio.',
    intro:
      'En alimentación el cliente compra varias veces por semana. Es el negocio donde un club VIP tiene más sentido: cada visita cuenta y un detalle a tiempo marca la diferencia frente al supermercado.',
    problema:
      'Los supermercados tienen su tarjeta de puntos; tú tienes el trato y la calidad. Con el club sumas lo mejor de los dos sin complicarte.',
    usos: [
      { t: 'Bienvenida', d: 'Una barra de pan, una pieza de fruta de temporada o un descuento por apuntarse al club.' },
      { t: 'Cumpleaños', d: 'El detalle de cumpleaños llega solo, sin que tengas que apuntar fechas en ningún sitio.' },
      { t: 'Recomendaciones de vecinos', d: 'Los clientes invitan a vecinos y familiares con su enlace y ambos ganan un premio.' },
      { t: 'Reseñas en Google', d: 'Más opiniones reales para que te encuentren quienes se acaban de mudar al barrio.' },
    ],
    regalos: ['Barra de pan o bollería', 'Fruta de temporada', 'Descuento en el pedido del fin de semana', 'Tarta de cumpleaños con descuento'],
    plan: 'crecimiento',
    planPorque: 'La captación por recomendación funciona muy bien en tiendas de barrio, donde todo el mundo se conoce.',
    faqs: [
      { q: '¿Cuánto tiempo me lleva en el mostrador?', a: 'Unos segundos: el cliente enseña su QR y tú lo escaneas o buscas su nombre. El resto (avisos, regalos, recomendaciones) va solo.' },
      { q: '¿Puedo dar puntos por compra?', a: 'Sí. Configuras cuántos puntos da cada visita y qué premio se consigue al llegar a una cifra.' },
      { q: '¿Hay permanencia?', a: 'No. Pagas mes a mes y te das de baja cuando quieras.' },
    ],
  },
  {
    slug: 'fidelizacion-gimnasios-academias',
    emoji: '🏋️',
    nombre: 'Gimnasios y academias',
    ejemplos: 'Gimnasios, estudios, academias y autoescuelas.',
    title: 'Fidelización de socios para gimnasios, estudios y academias',
    description:
      'Reduce bajas y consigue socios nuevos por recomendación en tu gimnasio o academia: club VIP, regalo de cumpleaños, invita a un amigo y reseñas.',
    h1: 'Menos bajas y más socios nuevos en tu gimnasio o academia.',
    intro:
      'En un gimnasio o una academia, cada baja duele y cada alumno que trae a un amigo vale oro. El club premia a los socios que siguen contigo y convierte las recomendaciones en un sistema.',
    problema:
      'Los socios se apuntan con ganas y a los pocos meses dejan de venir. Un detalle en su cumpleaños o un premio por traer a un amigo les recuerda por qué se apuntaron.',
    usos: [
      { t: 'Invita a un amigo', d: 'El canal de captación más rentable de un gimnasio, ahora automático: enlace personal, premio para los dos.' },
      { t: 'Cumpleaños', d: 'Una sesión de entrenamiento personal, un batido o una clase especial como regalo.' },
      { t: 'Reseñas en Google', d: 'Quien busca gimnasio compara opiniones. Te ayudamos a que tus socios contentos las dejen.' },
      { t: 'Campañas de matrícula', d: 'Septiembre y enero son clave: avisa a antiguos socios y a sus amigos.' },
    ],
    regalos: ['Sesión de entrenamiento personal', 'Batido o bebida isotónica', 'Clase de prueba para un amigo', 'Descuento en la matrícula'],
    plan: 'crecimiento',
    planPorque: 'La captación por recomendación y las reseñas son lo que más socios nuevos trae a un gimnasio pequeño.',
    faqs: [
      { q: '¿Sustituye a mi programa de gestión de socios?', a: 'No, lo complementa. Tu programa sigue gestionando cuotas y accesos; el club se ocupa de premiar y de traer socios nuevos.' },
      { q: '¿Puedo pedir datos como el objetivo o el horario preferido?', a: 'Sí. Puedes añadir campos propios al formulario de alta del club: texto, listas, fechas, casillas…' },
      { q: '¿Y si tengo más de 100 socios?', a: 'A partir del plan Expansión los miembros son ilimitados.' },
    ],
  },
];

// Página local (Ocaña y comarca).
export const local = {
  slug: 'fidelizacion-clientes-ocana-aranjuez',
  title: 'Fidelización de clientes en Ocaña, Aranjuez y la Mesa de Ocaña',
  description:
    'Programa de fidelización para comercios y negocios de Ocaña, Aranjuez, la Mesa de Ocaña y el sur de Madrid. Te lo dejamos funcionando en persona.',
  pueblos: [
    'Ocaña', 'Noblejas', 'Dosbarrios', 'Villarrubia de Santiago', 'Huerta de Valdecarábanos', 'Yepes',
    'Villatobas', 'Aranjuez', 'Villacañas', 'Fuenlabrada', 'sur de Madrid',
  ],
};
