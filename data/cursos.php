<?php

/**
 * Catálogo de cursos (Formación técnica GAPI).
 * Temáticas de ejemplo: la oferta definitiva está por confirmar con el cliente.
 *
 * tipo: 'gratis' | 'pago'
 * url:  enlace al curso en la plataforma; vacío = se pide informes por WhatsApp.
 */

return [
	[
		'slug'      => 'introduccion-neumatica',
		'titulo'    => 'Introducción a la neumática',
		'tipo'      => 'gratis',
		'modalidad' => 'Modalidad en línea',
		'img'       => 'assets/images/gapi/productos/dsnu.webp',
		'url'       => '',
		'destacado' => true,
	],
	[
		'slug'      => 'electroneumatica-aplicada',
		'titulo'    => 'Electroneumática aplicada',
		'tipo'      => 'pago',
		'modalidad' => 'Modalidad en línea',
		'img'       => 'assets/images/gapi/productos/terminal-valvulas.webp',
		'url'       => '',
	],
	[
		'slug'      => 'sensores-industriales',
		'titulo'    => 'Sensores industriales',
		'tipo'      => 'pago',
		'modalidad' => 'Modalidad en línea',
		'img'       => 'assets/images/gapi/productos/sensor-magnetico.webp',
		'url'       => '',
	],
];
