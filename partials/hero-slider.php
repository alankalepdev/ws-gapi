<?php
/**
 * Slider principal de Inicio (Swiper).
 * Cada diapositiva: panel azul con texto (HTML) + área visual a la derecha.
 *  - 'grid'  => cuadrícula de productos FESTO
 *  - 'photo' => imagen de fondo (1600×900 px recomendado, sin texto)
 */
$hero_tiles = [
	['DNC',                  'assets/images/gapi/productos/cilindro-dnc.webp',     'cilindros-neumaticos'],
	['DSNU',                 'assets/images/gapi/productos/dsnu.webp',             'cilindros-neumaticos'],
	['Ejes eléctricos',      'assets/images/gapi/productos/eje-electrico.webp',    'ejes-electricos'],
	['Preparación de aire',  'assets/images/gapi/productos/frl.webp',              'preparacion-del-aire'],
	['MFH',                  'assets/images/gapi/productos/mfh.webp',              'valvulas-mfh'],
	['Multiplicador de aire','assets/images/gapi/productos/multiplicador.webp',    'multiplicadores-de-presion'],
	['Sensores',             'assets/images/gapi/productos/sensor-magnetico.webp', 'sensores'],
	['Generador de vacío',   'assets/images/gapi/productos/generador-vacio.webp',  'generadores-de-vacio'],
	['Ventosas',             'assets/images/gapi/productos/ventosa.webp',          'ventosas'],
	['VUVG',                 'assets/images/gapi/productos/vuvg.webp',             'electrovalvulas-vuvg'],
];

$hero_slides = [
	[
		'type'  => 'grid',
		'festo' => true,
		'title' => 'Automatización industrial con <span>tecnología FESTO</span>',
		'desc'  => 'Productos de alta rotación, soluciones especiales y asesoría técnica para maximizar tu productividad.',
		'btns'  => [['Explorar catálogo', 'equipos.php', 'gapi-btn-sky', 'book'], ['Solicitar cotización', 'contacto.php', 'gapi-btn-white', 'file']],
	],
	[
		'type'  => 'photo',
		'img'   => 'assets/images/gapi/banners/estacion-neumatica.webp',
		'tag'   => 'Proyectos especiales',
		'title' => 'Soluciones <span>a la medida</span> de tu proceso',
		'desc'  => 'Desarrollo e integración de soluciones de automatización con tecnología FESTO para aplicaciones confiables.',
		'btns'  => [['Hablemos de tu proyecto', 'contacto.php', 'gapi-btn-sky', 'arrow-right'], ['Conoce GAPI', 'about.php', 'gapi-btn-white', 'users']],
	],
	[
		'type'  => 'photo',
		'img'   => 'assets/images/gapi/banners/rack-festo.webp',
		'pos'   => 'center 45%',
		'tag'   => 'Suministro industrial',
		'title' => 'Alta disponibilidad para <span>tu operación</span>',
		'desc'  => 'Amplio catálogo de componentes y equipos para automatización, con inventario constante y envíos a todo México.',
		'btns'  => [['Ver productos', 'equipos.php', 'gapi-btn-sky', 'grid'], ['Cotiza por WhatsApp', wa('Hola GAPI, quiero cotizar productos FESTO.'), 'gapi-btn-white', 'whatsapp']],
	],
];
?>
<section class="gapi-hero" aria-label="Destacados">
	<div class="swiper" id="gapiHeroSwiper">
		<div class="swiper-wrapper">
			<?php foreach ($hero_slides as $i => $s): ?>
				<div class="swiper-slide">
					<div class="gapi-slide">
						<div class="gapi-slide-panel">
							<?php if (!empty($s['festo'])): ?>
								<img class="gapi-slide-festo gapi-slide-anim" src="assets/images/gapi/festo-official-partner.webp" alt="FESTO Official Partner" width="900" height="80">
							<?php else: ?>
								<span class="gapi-slide-tag gapi-slide-anim"><?= e($s['tag']) ?></span>
							<?php endif; ?>
							<<?= $i === 0 ? 'h1' : 'h2' ?> class="gapi-slide-title gapi-slide-anim"><?= $s['title'] ?></<?= $i === 0 ? 'h1' : 'h2' ?>>
							<p class="gapi-slide-desc gapi-slide-anim"><?= e($s['desc']) ?></p>
							<div class="gapi-slide-btns gapi-slide-anim">
								<?php foreach ($s['btns'] as [$label, $href, $cls, $ico]): ?>
									<a class="gapi-btn <?= $cls ?>" href="<?= e($href) ?>"<?= str_starts_with($href, 'https://wa.me') ? ' target="_blank" rel="noopener"' : '' ?>><?= icon($ico) ?> <?= e($label) ?></a>
								<?php endforeach; ?>
							</div>
						</div>
						<?php if ($s['type'] === 'grid'): ?>
							<div class="gapi-slide-media">
								<div class="gapi-prod-grid">
									<?php foreach ($hero_tiles as [$name, $img, $slug]): ?>
										<a class="gapi-prod-tile" href="fichas.php?cat=<?= e($slug) ?>">
											<img src="<?= e($img) ?>" alt="<?= e($name) ?> FESTO" width="700" height="700"<?= $i ? ' loading="lazy"' : '' ?>>
											<span><?= e($name) ?></span>
										</a>
									<?php endforeach; ?>
								</div>
							</div>
						<?php else: ?>
							<div class="gapi-slide-media gapi-slide-photo" role="img" aria-label="<?= e(strip_tags($s['title'])) ?>" style="background-image:url('<?= e($s['img']) ?>');<?= isset($s['pos']) ? 'background-position:' . e($s['pos']) . ';' : '' ?>"></div>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<div class="swiper-button-prev"></div>
		<div class="swiper-button-next"></div>
		<div class="swiper-pagination"></div>
		<div class="slider-progress" id="sliderProgress"></div>
	</div>
</section>
