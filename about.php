<?php
require_once __DIR__ . '/partials/helpers.php';

$page_title       = 'Nosotros | GAPI – Comercializadora de Equipos Automáticos';
$page_description = 'Conoce a GAPI: más de 20 años impulsando la automatización industrial en México como Distribuidor Oficial FESTO. Misión, visión, valores, industrias que atendemos y servicios.';
$page_breadcrumb  = [['Nosotros', 'about.php']];
$page_body_class  = require __DIR__ . '/partials/body-class.php';
$page_id          = 'about';
$page_has_form    = true;
$page_header_extra = '';

$stats = [
	['award',   '20+',        'Años de experiencia', true],
	['map-pin', 'Cobertura nacional', 'Envíos a todo México', false, true],
	['headset', '24/7',       'Asesoría técnica', false],
	['box',     '5,000+',     'Productos y soluciones', false],
];
$mvv = [
	['target', 'Misión',     'Ofrecer soluciones de automatización industrial que optimicen procesos, incrementen la productividad y generen valor sostenible para nuestros clientes.', true],
	['eye',    'Visión',     'Ser la empresa líder en soluciones de automatización industrial en México, reconocida por nuestra calidad, innovación y servicio.', false],
	['users',  'Valores',    'Honestidad, compromiso, trabajo en equipo, innovación y enfoque en el cliente.', false],
	['shield', 'Compromiso', 'Brindar soluciones confiables, eficientes y con el respaldo de las mejores marcas del mercado.', false],
];
$why = [
	['clock',   'Disponibilidad',          'Respuesta rápida y productos listos para mantener tu operación.'],
	['user',    'Atención personalizada',  'Asesoría técnica especializada en cada etapa de tu proyecto.'],
	['badge',   'Productos originales',    'Trabajamos con marcas líderes que garantizan calidad y rendimiento.'],
	['wrench',  'Soporte técnico',         'Acompañamiento integral antes, durante y después de tu compra.'],
	['puzzle',  'Soluciones a medida',     'Diseñamos propuestas que se adaptan a tus necesidades.'],
	['truck',   'Tiempos de entrega',      'Logística eficiente y envíos a todo México.'],
];
$industrias = [
	['factory', 'Manufactura',         'assets/images/gapi/industrias/manufactura.webp'],
	['box',     'Empaque',             'assets/images/gapi/industrias/empaque.webp'],
	['bottle',  'Alimentos y bebidas', 'assets/images/gapi/industrias/alimentos-bebidas.webp'],
	['car',     'Automotriz',          'assets/images/gapi/industrias/automotriz.webp'],
];
$servicios = [
	['warehouse', 'Suministro industrial',    'Amplio catálogo de componentes y equipos para automatización.'],
	['cylinder',  'Automatización neumática', 'Soluciones con tecnología FESTO para aplicaciones confiables.'],
	['blueprint', 'Proyectos especiales',     'Desarrollo e integración de soluciones a la medida.'],
	['gear',      'Mantenimiento',            'Servicios preventivos y correctivos para tus sistemas.'],
	['hard-hat',  'Asesoría técnica',         'Ingeniería, selección de equipos y capacitación especializada.'],
];

require 'partials/head.php';
?>

<body class="<?= $page_body_class ?>" data-page="<?= $page_id ?>">
	<div id="Wrapper">
		<?php require 'partials/header.php'; ?>

		<div id="Content">
			<!-- Banner -->
			<section class="gapi-page-hero">
				<div class="gapi-wrap gapi-page-hero-grid">
					<div>
						<span class="gapi-eyebrow">Sobre GAPI</span>
						<h1>Impulsamos la automatización industrial con respaldo y experiencia</h1>
						<p class="lead">En GAPI somos especialistas en soluciones de automatización industrial. Brindamos soporte técnico y suministro estratégico para que tu operación sea más eficiente, productiva y competitiva.</p>
						<a class="gapi-btn gapi-btn-primary" href="#hablemos">Hablemos de tu proyecto <?= icon('arrow-right') ?></a>
						<div class="gapi-festo-badge">
							<div class="gapi-festo-badge-box"><small>Distribuidor Oficial</small><strong>FESTO</strong></div>
							<span>Calidad. Innovación.<br>Confiabilidad.</span>
						</div>
					</div>
					<div class="gapi-page-hero-photo">
						<img src="assets/images/gapi/banners/nosotros-ingenieros.webp" alt="Ingenieros de GAPI revisando una estación de automatización" width="1400" height="933">
					</div>
				</div>
			</section>

			<!-- Cifras -->
			<div class="gapi-wrap">
				<div class="gapi-stats">
					<?php foreach ($stats as $s): ?>
						<div class="gapi-stat<?= !empty($s[3]) ? ' is-featured' : '' ?><?= !empty($s[4]) ? ' is-text' : '' ?>">
							<?= icon($s[0]) ?>
							<div><strong><?= e($s[1]) ?></strong><span><?= e($s[2]) ?></span></div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<!-- Quiénes somos -->
			<section class="gapi-section">
				<div class="gapi-wrap gapi-about">
					<div class="gapi-about-photo">
						<img src="assets/images/gapi/banners/estacion-neumatica.webp" alt="Estación neumática con componentes FESTO" width="1400" height="1120" loading="lazy">
					</div>
					<div>
						<h2>Quiénes somos</h2>
						<div class="gapi-bars"><i></i><i></i></div>
						<p>En GAPI nos dedicamos a la comercialización de equipos y componentes para automatización industrial. Trabajamos con las mejores marcas del mercado para ofrecer soluciones confiables, eficientes y a la medida de cada proceso.</p>
						<p>Nuestro equipo de ingenieros y especialistas brinda soporte técnico, configuración, capacitación y suministro estratégico para mantener tu operación siempre en movimiento.</p>
						<ul class="gapi-checks">
							<li><?= icon('check') ?> Más de dos décadas siendo aliados de la industria.</li>
							<li><?= icon('check') ?> Atención personalizada y asesoría de expertos.</li>
							<li><?= icon('check') ?> Comprometidos con la calidad y la mejora continua.</li>
						</ul>
					</div>
				</div>
				<div class="gapi-wrap" style="margin-top:48px">
					<div class="gapi-mvv">
						<?php foreach ($mvv as [$ico, $t, $d, $feat]): ?>
							<div class="gapi-mvv-card<?= $feat ? ' is-featured' : '' ?>">
								<?= icon($ico) ?>
								<h3><?= e($t) ?></h3>
								<p><?= e($d) ?></p>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</section>

			<!-- ¿Por qué elegir GAPI? -->
			<section class="gapi-section gapi-mt-0" style="padding-top:20px">
				<div class="gapi-wrap">
					<div class="gapi-title-center"><h2 class="gapi-title">¿Por qué elegir GAPI?</h2></div>
					<div class="gapi-why">
						<?php foreach ($why as [$ico, $t, $d]): ?>
							<div class="gapi-why-card"><?= icon($ico) ?><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div>
						<?php endforeach; ?>
					</div>
				</div>
			</section>

			<!-- Industrias -->
			<section class="gapi-section gapi-bg-soft-grad">
				<div class="gapi-wrap">
					<div class="gapi-title-center"><h2 class="gapi-title">Industrias que atendemos</h2></div>
					<div class="gapi-ind">
						<?php foreach ($industrias as [$ico, $t, $img]): ?>
							<div class="gapi-ind-card">
								<img src="<?= e($img) ?>" alt="Industria: <?= e($t) ?>" width="800" height="500" loading="lazy">
								<div class="gapi-ind-icon"><?= icon($ico) ?></div>
								<h3><?= e($t) ?></h3>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</section>

			<!-- Servicios -->
			<section class="gapi-section">
				<div class="gapi-wrap">
					<div class="gapi-services">
						<div class="gapi-services-photo" role="img" aria-label="Rack con componentes neumáticos FESTO" style="background-image:url('assets/images/gapi/banners/rack-festo.webp')"></div>
						<div class="gapi-services-body">
							<h2>Servicios que ofrecemos</h2>
							<div class="gapi-services-grid">
								<?php foreach ($servicios as [$ico, $t, $d]): ?>
									<div class="gapi-service"><?= icon($ico) ?><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div>
								<?php endforeach; ?>
							</div>
						</div>
					</div>
				</div>
			</section>

			<!-- Hablemos de tu proyecto -->
			<section class="gapi-section gapi-bg-soft" id="hablemos">
				<div class="gapi-wrap gapi-talk">
					<div>
						<h2>Hablemos de tu proyecto</h2>
						<p>Nuestro equipo está listo para asesorarte y ofrecerte la mejor solución para tu industria.</p>
						<div class="gapi-talk-actions">
							<a class="gapi-btn gapi-btn-primary" href="contacto.php">Solicitar cotización <?= icon('arrow-right') ?></a>
							<a class="gapi-btn gapi-btn-outline" href="<?= e(wa('Hola GAPI, quiero platicar sobre un proyecto.')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Escríbenos por WhatsApp</a>
						</div>
					</div>
					<div class="gapi-card">
						<?php $form_compact = true; $form_select = true; require 'partials/contact-form.php'; ?>
					</div>
					<div class="gapi-contact-box">
						<h3>Contáctanos</h3>
						<ul>
							<li><?= icon('phone') ?><a href="tel:<?= e(str_replace(' ', '', $site['phone'])) ?>"><?= e($site['phone_display']) ?></a></li>
							<li><?= icon('mail') ?><a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a></li>
							<li><?= icon('map-pin') ?><a href="<?= e($site['map_url']) ?>" target="_blank" rel="noopener"><?= e($site['address']['locality'] . ', ' . $site['address']['region']) ?><br>México</a></li>
							<li><?= icon('globe') ?><span>Envíos a todo México</span></li>
						</ul>
					</div>
				</div>
			</section>
		</div>

		<?php require 'partials/footer.php'; ?>
	</div>
	<?php require 'partials/scripts.php'; ?>
