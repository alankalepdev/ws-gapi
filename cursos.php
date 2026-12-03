<?php
require_once __DIR__ . '/partials/helpers.php';

$page_title       = 'Cursos | GAPI – Formación técnica en automatización industrial';
$page_description = 'Cursos en línea de automatización industrial de GAPI: neumática, electroneumática y sensores industriales. Comienza gratis con Introducción a la neumática.';
$page_breadcrumb  = [['Cursos', 'cursos.php']];
$page_body_class  = require __DIR__ . '/partials/body-class.php';
$page_id          = 'cursos';
$page_header_extra = '';

$cursos    = require __DIR__ . '/data/cursos.php';
$destacado = current(array_filter($cursos, fn($c) => !empty($c['destacado']))) ?: $cursos[0];
$pago_hero = current(array_filter($cursos, fn($c) => $c['tipo'] === 'pago')) ?: null;
$gratis    = array_filter($cursos, fn($c) => $c['tipo'] === 'gratis');
$gratis_1  = $gratis ? reset($gratis) : $destacado;

/** Enlace del curso: su URL en la plataforma o, si aún no existe, WhatsApp con el nombre del curso. */
$curso_url = function (array $c): string {
	if (!empty($c['url'])) return $c['url'];
	$msg = $c['tipo'] === 'gratis'
		? 'Hola GAPI, quiero comenzar el curso gratuito "' . $c['titulo'] . '".'
		: 'Hola GAPI, quiero información del curso "' . $c['titulo'] . '".';
	return wa($msg);
};
$is_ext = fn(array $c): string => empty($c['url']) ? ' target="_blank" rel="noopener"' : '';

$pasos = [
	['play-monitor', 'Elige tu curso',        'Encuentra el tema que te interesa.'],
	['list',         'Consulta el temario',   'Conoce el contenido y la modalidad.'],
	['graduation',   'Inscríbete y aprende',  'Sigue las indicaciones de acceso.'],
];
$faqs = [
	['¿Cómo accedo a los cursos gratuitos?', 'Da clic en «Comenzar gratis» en el curso que te interese. Un asesor de GAPI te enviará las indicaciones de acceso y podrás avanzar a tu ritmo, en línea.'],
	['¿Dónde consulto el temario?',          'Cada curso tiene su temario y modalidad. Da clic en «Ver curso» y te compartimos el contenido completo, la duración y los requisitos.'],
	['¿Cómo me inscribo a un curso de pago?', 'Da clic en «Ver curso» o escríbenos por WhatsApp. Te enviamos la información de costo, forma de pago y fechas, y al confirmar tu inscripción recibes tu acceso.'],
];

require 'partials/head.php';
?>

<body class="<?= $page_body_class ?>" data-page="<?= $page_id ?>">
	<div id="Wrapper">
		<?php require 'partials/header.php'; ?>

		<div id="Content">
			<!-- Hero -->
			<section class="gapi-cur-hero">
				<div class="gapi-wrap gapi-cur-hero-text">
					<span class="gapi-cur-kicker">Formación técnica GAPI</span>
					<h1>Aprende hoy. Transforma la industria.</h1>
					<p>Cursos en línea de automatización industrial.</p>
					<div class="gapi-cur-actions">
						<a class="gapi-btn gapi-btn-primary" href="#catalogo">Explorar cursos</a>
						<a class="gapi-btn gapi-btn-white" href="#comienza">Comenzar gratis</a>
					</div>
				</div>
				<div class="gapi-wrap gapi-cur-stage">
					<div class="gapi-cur-podium" aria-hidden="true">
						<img class="p p1" src="assets/images/gapi/productos/terminal-valvulas.webp" alt="" width="700" height="700">
						<img class="p p2" src="assets/images/gapi/productos/regulador.webp" alt="" width="700" height="700">
						<img class="p p3" src="assets/images/gapi/productos/musculo.webp" alt="" width="700" height="700">
					</div>
					<?php if ($pago_hero): ?>
						<div class="gapi-cur-float">
							<h2><?= e($pago_hero['titulo']) ?></h2>
							<span class="gapi-cur-tag is-pago">De pago</span>
							<a class="gapi-btn gapi-btn-navy gapi-btn-sm" href="<?= e($curso_url($pago_hero)) ?>"<?= $is_ext($pago_hero) ?>>Ver curso <?= icon('chevron-right') ?></a>
						</div>
					<?php endif; ?>
				</div>
			</section>

			<!-- Comienza sin costo -->
			<section class="gapi-cur-free" id="comienza">
				<div class="gapi-wrap gapi-cur-free-inner">
					<div class="gapi-cur-free-text">
						<h2>Comienza sin costo</h2>
						<p class="gapi-cur-free-name"><strong><?= e($gratis_1['titulo']) ?></strong> <span class="gapi-cur-tag is-gratis">Gratuito</span></p>
						<p><?= e($gratis_1['modalidad']) ?></p>
					</div>
					<img class="gapi-cur-free-img" src="<?= e($gratis_1['img']) ?>" alt="<?= e($gratis_1['titulo']) ?>" width="700" height="700" loading="lazy">
					<a class="gapi-btn gapi-btn-navy" href="<?= e($curso_url($gratis_1)) ?>"<?= $is_ext($gratis_1) ?>>Comenzar gratis <?= icon('chevron-right') ?></a>
				</div>
			</section>

			<!-- Catálogo -->
			<section class="gapi-section gapi-cur-catalog" id="catalogo">
				<div class="gapi-wrap">
					<h2 class="gapi-cur-title">Encuentra tu próximo curso</h2>
					<div class="gapi-cur-tools">
						<label class="gapi-cur-search">
							<?= icon('search') ?>
							<input type="search" id="curSearch" placeholder="Buscar cursos" aria-label="Buscar cursos">
						</label>
						<div class="gapi-cur-filters" role="group" aria-label="Filtrar cursos">
							<button type="button" class="is-active" data-filter="all">Todos</button>
							<button type="button" data-filter="gratis">Gratuitos</button>
							<button type="button" data-filter="pago">De pago</button>
						</div>
					</div>
					<div class="gapi-cur-grid" id="curGrid">
						<?php foreach ($cursos as $c): $free = $c['tipo'] === 'gratis'; ?>
							<article class="gapi-cur-card" data-tipo="<?= e($c['tipo']) ?>" data-title="<?= e(mb_strtolower($c['titulo'])) ?>">
								<div class="gapi-cur-card-img"><img src="<?= e($c['img']) ?>" alt="<?= e($c['titulo']) ?>" width="700" height="700" loading="lazy"></div>
								<div class="gapi-cur-card-body">
									<span class="gapi-cur-tag <?= $free ? 'is-gratis' : 'is-pago' ?>"><?= $free ? 'Gratuito' : 'De pago' ?></span>
									<h3><?= e($c['titulo']) ?></h3>
									<p class="gapi-cur-mode"><?= icon('play-monitor') ?> <?= e($c['modalidad']) ?></p>
									<a class="gapi-btn <?= $free ? 'gapi-btn-primary' : 'gapi-btn-navy' ?> gapi-btn-block" href="<?= e($curso_url($c)) ?>"<?= $is_ext($c) ?>><?= $free ? 'Comenzar gratis' : 'Ver curso' ?></a>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
					<p class="gapi-cur-empty" id="curEmpty" hidden>No encontramos cursos con ese criterio.</p>
				</div>
			</section>

			<!-- Tres pasos -->
			<section class="gapi-cur-steps">
				<div class="gapi-wrap">
					<h2 class="gapi-cur-title is-light">Empieza en tres pasos</h2>
					<div class="gapi-cur-steps-grid">
						<?php foreach ($pasos as [$ico, $t, $d]): ?>
							<div class="gapi-cur-step"><?= icon($ico) ?><div><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div></div>
						<?php endforeach; ?>
					</div>
				</div>
			</section>

			<!-- Preguntas frecuentes -->
			<section class="gapi-section gapi-cur-faq">
				<div class="gapi-wrap gapi-cur-faq-grid">
					<div class="gapi-cur-faq-head">
						<h2 class="gapi-cur-title">Resolvemos tus dudas</h2>
						<p>Encuentra orientación antes de comenzar.</p>
					</div>
					<div class="gapi-cur-faq-list">
						<?php foreach ($faqs as [$q, $a]): ?>
							<details>
								<summary><?= e($q) ?></summary>
								<p><?= e($a) ?></p>
							</details>
						<?php endforeach; ?>
					</div>
				</div>
			</section>

			<!-- CTA final -->
			<section class="gapi-cur-cta-wrap">
				<div class="gapi-wrap">
					<div class="gapi-cur-cta">
						<h2>Tu siguiente nivel empieza aquí.</h2>
						<div class="gapi-cur-actions">
							<a class="gapi-btn gapi-btn-primary" href="#catalogo">Explorar cursos</a>
							<a class="gapi-btn gapi-btn-outline" href="#comienza">Comenzar gratis</a>
						</div>
					</div>
				</div>
			</section>
		</div>

		<?php require 'partials/footer.php'; ?>
	</div>
	<?php
	$page_extra_js = <<<'JS'
	<script>
		// Buscador + filtros del catálogo de cursos
		(function () {
			var input = document.getElementById('curSearch'), btns = document.querySelectorAll('.gapi-cur-filters button'),
				cards = document.querySelectorAll('#curGrid .gapi-cur-card'), empty = document.getElementById('curEmpty'), filter = 'all';
			function norm(s) { return s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, ''); }
			function apply() {
				var q = norm(input.value.trim()), shown = 0;
				cards.forEach(function (c) {
					var ok = (filter === 'all' || c.dataset.tipo === filter) && (!q || norm(c.dataset.title).indexOf(q) !== -1);
					c.hidden = !ok; if (ok) shown++;
				});
				empty.hidden = shown > 0;
			}
			btns.forEach(function (b) {
				b.addEventListener('click', function () {
					btns.forEach(function (x) { x.classList.toggle('is-active', x === b); });
					filter = b.dataset.filter; apply();
				});
			});
			input.addEventListener('input', apply);
		})();
	</script>
	JS;
	require 'partials/scripts.php';
	?>
