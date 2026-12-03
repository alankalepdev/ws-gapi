<?php

/**
 * Datos generales del sitio usados en todo el sitio: header, footer,
 * contacto, SEO (metas, Open Graph, JSON-LD), sitemap y llms.txt.
 * Cambia aquí un dato y se actualiza en todas las páginas.
 */

return [
	'url'         => 'https://gapi.mx',
	'name'        => 'GAPI',
	'legal_name'  => 'Comercializadora de Equipos Automáticos GAPI, S.A. de C.V.',
	'tagline'     => 'Automatización industrial con tecnología FESTO',
	'description' => 'Comercializadora de equipos automáticos y Distribuidor Oficial FESTO en México: cilindros neumáticos, electroválvulas, preparación de aire, vacío, sensores y ejes eléctricos, con asesoría técnica y envíos a todo México.',
	'logo'        => 'assets/images/gapi/gapi-logo.png',
	'og_image'    => 'assets/images/gapi/banners/nosotros-ingenieros.webp',

	// Teléfono y WhatsApp
	'phone'         => '+52 871 752 6246',
	'phone_display' => '+52 (871) 752 6246',
	'whatsapp'      => '528717526246',          // Número para wa.me (sin + ni espacios)
	'whatsapp_display' => '+52 (871) 752 6246',

	// Correos
	'email'         => 'ventas@gapi.mx',          // Correo público
	'form_email'    => 'contacto@gapi.mx',        // Recibe los mensajes del formulario

	'address'     => [
		'street'   => 'Av. Sistemas Eléctricos Rda 504, Vía Láctea, Torre 58',
		'locality' => 'San Luis Potosí',
		'region'   => 'S.L.P.',
		'postal'   => '78395',
		'country'  => 'MX',
	],
	'map_url'     => 'https://maps.app.goo.gl/77ENN6uiBuazjXWS9',
	'map_url_cdmx' => 'https://maps.app.goo.gl/eDy2HdeNyyNHWiNx5', // Sucursal Ciudad de México
	'map_embed_cdmx' => 'https://www.google.com/maps?q=19.641994,-99.18478&z=16&output=embed',
	'map_embed'   => 'https://www.google.com/maps?q=22.131946,-100.9218684&z=16&output=embed',

	'hours'         => ['days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'], 'opens' => '08:00', 'closes' => '18:00'],
	'hours_display' => 'Lunes a Viernes: 8:00 a.m. – 6:00 p.m.',
	'support'       => 'Soporte técnico 24/7',

	// Cursos: URL de la plataforma de aprendizaje (botón «Mi aprendizaje»).
	// Vacío = el botón abre WhatsApp para solicitar acceso.
	'cursos_login'  => '',

	// Redes sociales: agregar las URLs cuando existan, p. ej.
	// 'facebook' => 'https://facebook.com/...', 'linkedin' => 'https://linkedin.com/company/...'
	'social'      => [],
];
