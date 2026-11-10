<?php

/**
 * Catálogo de productos FESTO de GAPI.
 *
 * Alimenta: Productos (equipos.php), detalle de producto (fichas.php?cat=slug),
 * Inicio, footer, sitemap y llms.txt.
 *
 *  slug      URL del detalle (fichas.php?cat=slug)
 *  title     Nombre de la categoría
 *  subtitle  Producto/serie mostrado en la tarjeta
 *  img       Imagen del producto (fondo blanco o transparente)
 *  desc      Descripción corta
 *  features  Características principales (detalle)
 *  apps      Aplicaciones típicas (detalle)
 *  keywords  Palabras extra para el buscador de la página Productos
 */

return [
	[
		'slug'     => 'cilindros-neumaticos',
		'title'    => 'Cilindros neumáticos',
		'subtitle' => 'Cilindro DSNU',
		'img'      => 'assets/images/gapi/productos/dsnu.webp',
		'desc'     => 'Cilindros neumáticos FESTO para movimiento lineal confiable: cilindros redondos DSNU y cilindros normalizados DNC para aplicaciones de uso general y de alta exigencia.',
		'features' => ['Cilindros redondos DSNU y normalizados DNC', 'Doble efecto con detección de posición', 'Amplia gama de diámetros y carreras', 'Accesorios de montaje disponibles'],
		'apps'     => ['Manufactura', 'Empaque', 'Automotriz', 'Alimentos y bebidas'],
		'keywords' => 'dsnu dnc cilindro actuador iso',
	],
	[
		'slug'     => 'ejes-electricos',
		'title'    => 'Ejes eléctricos',
		'subtitle' => 'Eje cartesiano',
		'img'      => 'assets/images/gapi/productos/eje-electrico.webp',
		'desc'     => 'Ejes eléctricos y sistemas cartesianos FESTO para posicionamiento preciso, ideales para pick & place, manipulación y procesos de automatización eléctrica.',
		'features' => ['Movimiento eléctrico de alta precisión', 'Configuraciones cartesianas de varios ejes', 'Integración con controladores y motores', 'Diseño robusto para operación continua'],
		'apps'     => ['Pick & place', 'Manipulación', 'Ensamble', 'Automatización eléctrica'],
		'keywords' => 'eje electrico cartesiano lineal motor servo',
	],
	[
		'slug'     => 'preparacion-del-aire',
		'title'    => 'Preparación del aire',
		'subtitle' => 'Unidad FRL',
		'img'      => 'assets/images/gapi/productos/frl.webp',
		'desc'     => 'Unidades de preparación de aire FESTO (filtro, regulador y lubricador) para asegurar aire limpio y a la presión correcta, prolongando la vida útil de tus equipos neumáticos.',
		'features' => ['Filtros, reguladores y lubricadores', 'Combinaciones modulares FRL', 'Manómetro para monitoreo de presión', 'Protege válvulas y cilindros'],
		'apps'     => ['Líneas neumáticas', 'Maquinaria industrial', 'Tableros neumáticos'],
		'keywords' => 'frl filtro regulador lubricador tratamiento aire manometro',
	],
	[
		'slug'     => 'valvulas-mfh',
		'title'    => 'Válvulas MFH',
		'subtitle' => 'Válvula MFH',
		'img'      => 'assets/images/gapi/productos/mfh.webp',
		'desc'     => 'Válvulas FESTO serie MFH, robustas y de probada confiabilidad para el control de actuadores neumáticos en aplicaciones industriales.',
		'features' => ['Diseño robusto y probado', 'Accionamiento eléctrico o neumático', 'Montaje individual o en bloque', 'Larga vida útil'],
		'apps'     => ['Control de cilindros', 'Maquinaria general', 'Automatización neumática'],
		'keywords' => 'mfh valvula solenoide',
	],
	[
		'slug'     => 'electrovalvulas-vuvg',
		'title'    => 'Electroválvulas VUVG',
		'subtitle' => 'Válvula VUVG',
		'img'      => 'assets/images/gapi/productos/vuvg.webp',
		'desc'     => 'Electroválvulas FESTO serie VUVG: compactas, de alto caudal y fáciles de integrar, disponibles en montaje individual o en terminal de válvulas.',
		'features' => ['Diseño compacto de alto caudal', 'Montaje individual o en manifold', 'Varias funciones de válvula', 'Fácil integración y mantenimiento'],
		'apps'     => ['Terminales de válvulas', 'Empaque', 'Manufactura'],
		'keywords' => 'vuvg electrovalvula valvula solenoide terminal manifold',
	],
	[
		'slug'     => 'generadores-de-vacio',
		'title'    => 'Generadores de vacío',
		'subtitle' => 'Generador de vacío',
		'img'      => 'assets/images/gapi/productos/generador-vacio.webp',
		'desc'     => 'Generadores de vacío FESTO tipo eyector para manipulación de piezas, compactos y sin partes móviles, con respuesta rápida y bajo mantenimiento.',
		'features' => ['Principio Venturi, sin partes móviles', 'Respuesta rápida', 'Diseño compacto y ligero', 'Bajo mantenimiento'],
		'apps'     => ['Pick & place', 'Empaque', 'Manipulación de piezas'],
		'keywords' => 'vacio eyector venturi vasio',
	],
	[
		'slug'     => 'ventosas',
		'title'    => 'Ventosas',
		'subtitle' => 'Ventosa de vacío',
		'img'      => 'assets/images/gapi/productos/ventosa.webp',
		'desc'     => 'Ventosas de vacío FESTO para sujetar y manipular piezas de distintas formas y materiales con seguridad y precisión.',
		'features' => ['Diferentes formas y materiales', 'Soportes y conexiones integradas', 'Sujeción segura y precisa', 'Complemento ideal de generadores de vacío'],
		'apps'     => ['Empaque', 'Alimentos y bebidas', 'Manipulación de piezas'],
		'keywords' => 'ventosa vacio sujecion',
	],
	[
		'slug'     => 'sensores',
		'title'    => 'Sensores',
		'subtitle' => 'Sensor magnético',
		'img'      => 'assets/images/gapi/productos/sensor-magnetico.webp',
		'desc'     => 'Sensores FESTO para detección de posición y sensórica avanzada: sensores magnéticos para cilindros y detección precisa para aplicaciones críticas.',
		'features' => ['Detección de posición en cilindros', 'Montaje rápido en ranura', 'Indicador LED de estado', 'Cables y conectores disponibles'],
		'apps'     => ['Cilindros neumáticos', 'Control de procesos', 'Automatización'],
		'keywords' => 'sensor magnetico proximidad deteccion sensorica',
	],
	[
		'slug'     => 'multiplicadores-de-presion',
		'title'    => 'Multiplicadores de presión',
		'subtitle' => 'Multiplicador de presión',
		'img'      => 'assets/images/gapi/productos/multiplicador.webp',
		'desc'     => 'Multiplicadores de presión FESTO para elevar la presión de aire de forma local, solo donde tu proceso lo necesita, sin aumentar la presión de toda la red.',
		'features' => ['Aumento local de presión', 'Funcionamiento solo con aire comprimido', 'Ahorro de energía en la red', 'Diseño compacto'],
		'apps'     => ['Prensado', 'Sujeción', 'Maquinaria industrial'],
		'keywords' => 'multiplicador presion booster dpa aire',
	],
];
