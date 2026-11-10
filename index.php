<?php
require_once __DIR__ . '/partials/helpers.php';

$page_title       = 'GAPI | Automatización Industrial – Distribuidor Oficial FESTO en México';
$page_description = 'GAPI, Comercializadora de Equipos Automáticos y Distribuidor Oficial FESTO: cilindros, electroválvulas, preparación de aire, vacío, sensores y ejes eléctricos. Asesoría técnica y envíos a todo México.';
$page_body_class  = 'home ' . require __DIR__ . '/partials/body-class.php';
$page_id          = 'index';
$page_header_extra = '';
$page_extra_js    = <<<'JS'
<script>
(function () {
	var progressEl = document.getElementById('sliderProgress');
	new Swiper('#gapiHeroSwiper', {
		loop: true, speed: 800, effect: 'fade', fadeEffect: { crossFade: true }, autoHeight: false,
		autoplay: { delay: 7000, disableOnInteraction: false, pauseOnMouseEnter: true },
		pagination: { el: '#gapiHeroSwiper .swiper-pagination', clickable: true },
		navigation: { nextEl: '#gapiHeroSwiper .swiper-button-next', prevEl: '#gapiHeroSwiper .swiper-button-prev' },
		on: {
			autoplayTimeLeft: function (s, time, progress) { if (progressEl) progressEl.style.width = ((1 - progress) * 100) + '%'; }
		}
	});
})();
</script>
JS;

// Productos destacados del Inicio (enlazan al detalle o al catálogo)
$alta_rotacion = [
	['Cilindros',             'assets/images/gapi/productos/cilindro-dnc.webp',     'fichas.php?cat=cilindros-neumaticos'],
	['Electroválvulas',       'assets/images/gapi/productos/vuvg.webp',             'fichas.php?cat=electrovalvulas-vuvg'],
	['Preparación de aire',   'assets/images/gapi/productos/frl.webp',              'fichas.php?cat=preparacion-del-aire'],
	['Sensores',              'assets/images/gapi/productos/sensor-fotoelectrico.webp', 'fichas.php?cat=sensores'],
	['Accesorios neumáticos', 'assets/images/gapi/productos/racor.webp',            'equipos.php'],
];
$especiales = [
	['Terminales de válvulas',  'Soluciones modulares para control neumático eficiente.',              'assets/images/gapi/productos/terminal-valvulas.webp', 'fichas.php?cat=electrovalvulas-vuvg'],
	['Automatización eléctrica', 'Controladores, I/O y soluciones de automatización integradas.',       'assets/images/gapi/productos/eje-electrico.webp',     'fichas.php?cat=ejes-electricos'],
	['Sensórica avanzada',      'Detección precisa para aplicaciones críticas.',                       'assets/images/gapi/productos/sensor-fotoelectrico.webp', 'fichas.php?cat=sensores'],
];
$beneficios = [
	['award',   'Distribuidor Oficial FESTO', 'Socio oficial certificado por FESTO.'],
	['package', 'Alta disponibilidad',        'Inventario constante para entrega inmediata.'],
	['hard-hat','Asesoría técnica',           'Soporte especializado para cada aplicación.'],
	['truck',   'Envíos a todo México',       'Cobertura nacional con entregas seguras.'],
];
$valores = [
	['shield-lock', 'Experiencia y compromiso', 'Más de 20 años de experiencia en automatización industrial.'],
	['headset',     'Asesoría personalizada',   'Acompañamiento especializado para cada aplicación.'],
	['users',       'Trabajo en equipo',        'Colaboramos contigo en cada proyecto.'],
	['monitor',     'Diseño de proyectos',      'Soluciones a la medida de tus necesidades industriales.'],
	['coins',       'Precios competitivos',     'Opciones enfocadas en optimizar tu inversión.'],
	['package',     'Productos de calidad',     'Distribución de productos confiables para la industria.'],
];

require 'partials/head.php';
?>

<body class="<?= $page_body_class ?>" data-page="<?= $page_id ?>">
	<div id="Wrapper">
		<?php require 'partials/header.php'; ?>

		<div id="Content">
			<?php require 'partials/hero-slider.php'; ?>

			<!-- Beneficios -->
			<div class="gapi-wrap">
				<div class="gapi-benefits gapi-benefits-overlap">
					<?php foreach ($beneficios as [$ico, $t, $d]): ?>
						<div class="gapi-benefit">
							<div class="gapi-benefit-icon"><?= icon($ico) ?></div>
							<div><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<!-- Productos de alta rotación -->
			<section class="gapi-section-sm">
				<div class="gapi-wrap">
					<div class="gapi-title-line"><h2 class="gapi-title">Productos de alta rotación</h2></div>
					<div class="gapi-cat-grid">
						<?php foreach ($alta_rotacion as [$t, $img, $href]): ?>
							<a class="gapi-cat-card" href="<?= e($href) ?>">
								<img src="<?= e($img) ?>" alt="<?= e($t) ?> FESTO" width="700" height="700" loading="lazy">
								<div class="gapi-cat-card-foot"><span><?= e($t) ?></span><?= icon('chevron-right') ?></div>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
			</section>

			<!-- Productos especiales -->
			<section class="gapi-section-sm gapi-bg-soft-grad">
				<div class="gapi-wrap">
					<div class="gapi-title-line"><h2 class="gapi-title">Productos especiales</h2></div>
					<div class="gapi-special-grid">
						<?php foreach ($especiales as [$t, $d, $img, $href]): ?>
							<a class="gapi-special-card" href="<?= e($href) ?>">
								<img src="<?= e($img) ?>" alt="<?= e($t) ?>" width="700" height="700" loading="lazy">
								<div><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div>
								<?= icon('chevron-right') ?>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
			</section>

			<!-- Comercializadora de Equipos Automáticos -->
			<section class="gapi-section">
				<div class="gapi-wrap">
					<div class="gapi-brand-head">
						<img src="<?= e($site['logo']) ?>" alt="GAPI" width="343" height="167" loading="lazy">
						<div>
							<h2>Comercializadora de Equipos Automáticos</h2>
							<p>Asesoría y acompañamiento para encontrar soluciones de automatización industrial.</p>
						</div>
					</div>
					<div class="gapi-value-grid">
						<?php foreach ($valores as [$ico, $t, $d]): ?>
							<div class="gapi-value-card">
								<div class="gapi-value-icon"><?= icon($ico) ?></div>
								<h3><?= e($t) ?></h3>
								<p><?= e($d) ?></p>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</section>

			<!-- CTA WhatsApp -->
			<section style="padding-bottom:72px">
				<div class="gapi-wrap">
					<div class="gapi-cta">
						<div class="gapi-cta-icon"><?= icon('whatsapp') ?></div>
						<div>
							<h2>¿Listo para impulsar tu proceso?</h2>
							<p>Solicita tu cotización por WhatsApp y recibe atención inmediata.</p>
						</div>
						<div class="gapi-cta-actions">
							<a class="gapi-btn gapi-btn-primary" href="<?= e(wa('Hola GAPI, quiero solicitar una cotización.')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Cotiza por WhatsApp</a>
						</div>
					</div>
				</div>
			</section>
		</div>

		<?php require 'partials/footer.php'; ?>
	</div>
	<?php require 'partials/scripts.php';
