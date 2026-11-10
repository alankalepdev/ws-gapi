<?php
require_once __DIR__ . '/partials/helpers.php';

$page_title       = 'Productos FESTO | GAPI – Automatización Industrial';
$page_description = 'Catálogo GAPI de productos FESTO: cilindros neumáticos, ejes eléctricos, preparación del aire, válvulas MFH, electroválvulas VUVG, generadores de vacío, ventosas, sensores y multiplicadores de presión.';
$page_breadcrumb  = [['Productos', 'equipos.php']];
$page_body_class  = require __DIR__ . '/partials/body-class.php';
$page_id          = 'equipos';
$page_header_extra = '';
$page_schema      = [[
	'@type'           => 'ItemList',
	'name'            => 'Productos FESTO – GAPI',
	'numberOfItems'   => count($productos),
	'itemListElement' => array_map(fn($p, $i) => [
		'@type' => 'ListItem', 'position' => $i + 1, 'name' => $p['title'],
		'url'   => rtrim($site['url'], '/') . '/fichas.php?cat=' . $p['slug'],
	], $productos, array_keys($productos)),
]];
$page_extra_js = <<<'JS'
<script>
(function () {
	var input = document.getElementById('gapiSearch');
	var cards = document.querySelectorAll('.gapi-prod-card');
	var empty = document.getElementById('gapiEmpty');
	var count = document.getElementById('gapiCount');
	var norm = function (s) { return s.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, ''); };
	input.addEventListener('input', function () {
		var q = norm(input.value.trim()), n = 0;
		cards.forEach(function (c) {
			var show = !q || norm(c.dataset.search).indexOf(q) !== -1;
			c.style.display = show ? '' : 'none';
			if (show) n++;
		});
		empty.style.display = n ? 'none' : 'block';
		count.textContent = n + (n === 1 ? ' categoría' : ' categorías');
	});
})();
</script>
JS;

// Composición del banner: imagen transparente, left %, bottom %, width %
$podium_items = [
	['regulador',            21,  45, 14],
	['terminal-valvulas',    37,  45, 22],
	['musculo',              63,  47, 26],
	['cilindro-dnc',         10,  26, 19],
	['tubo',                 36,  27, 16],
	['racor',                62,  27, 13],
	['ventosa-azul',          2,   2, 14],
	['sensor-fotoelectrico', 34,   3,  8],
	['codo',                 56,   2, 14],
];

require 'partials/head.php';
?>

<body class="<?= $page_body_class ?>" data-page="<?= $page_id ?>">
	<div id="Wrapper">
		<?php require 'partials/header.php'; ?>

		<div id="Content">
			<!-- Banner -->
			<section class="gapi-prod-hero">
				<div class="gapi-podium" aria-hidden="true">
					<img class="gapi-podium-base" src="assets/images/gapi/banners/podio.webp" alt="" width="1400" height="424">
					<?php foreach ($podium_items as [$img, $l, $b, $w]): ?>
						<img class="p" src="assets/images/gapi/productos/<?= $img ?>.webp" alt="" width="700" height="700" style="left:<?= $l ?>%;bottom:<?= $b ?>%;width:<?= $w ?>%">
					<?php endforeach; ?>
				</div>
				<div class="gapi-wrap">
					<div class="gapi-prod-hero-text">
						<span class="gapi-logo-white">GAPI<b>//</b></span>
						<h1>Productos FESTO</h1>
						<p>Soluciones para la automatización industrial</p>
						<p class="gapi-prod-hero-tags">Neumática · Movimiento eléctrico · Vacío · Sensores</p>
						<a class="gapi-btn gapi-btn-sky" href="#catalogo">Explorar productos</a>
					</div>
				</div>
			</section>

			<div class="gapi-wrap">
				<nav class="gapi-breadcrumb" aria-label="Ruta">
					<a href="./"><?= icon('home') ?> Inicio</a><span>/</span><strong>Productos</strong>
				</nav>
			</div>

			<!-- Catálogo -->
			<section id="catalogo" style="padding:10px 0 60px">
				<div class="gapi-wrap gapi-catalog">
					<aside class="gapi-sidebar">
						<div class="gapi-side-cats">
							<h2>Categorías</h2>
							<ul>
								<li><a class="is-active" href="equipos.php"><?= icon('grid') ?> Todos los productos <?= icon('chevron-right') ?></a></li>
								<?php foreach ($productos as $p): ?>
									<li><a href="fichas.php?cat=<?= e($p['slug']) ?>"><img src="<?= e($p['img']) ?>" alt="" width="700" height="700" loading="lazy"> <?= e($p['title']) ?> <?= icon('chevron-right') ?></a></li>
								<?php endforeach; ?>
							</ul>
						</div>
						<div class="gapi-side-help">
							<?= icon('headset') ?>
							<div>
								<h3>Asesoría técnica</h3>
								<p>Te ayudamos a encontrar la mejor solución.</p>
								<a class="gapi-link" href="<?= e(wa('Hola GAPI, necesito asesoría técnica para elegir un producto.')) ?>" target="_blank" rel="noopener">Solicitar asesoría <?= icon('arrow-right') ?></a>
							</div>
						</div>
					</aside>

					<div>
						<div class="gapi-catalog-head">
							<div>
								<h2>Todos los productos</h2>
								<p id="gapiCount"><?= count($productos) ?> categorías</p>
							</div>
							<label class="gapi-search">
								<span class="gapi-sr-only">Buscar productos</span>
								<?= icon('search') ?>
								<input id="gapiSearch" type="search" placeholder="Buscar por nombre o código" autocomplete="off">
							</label>
						</div>
						<div class="gapi-prod-cards">
							<?php foreach ($productos as $p): $href = 'fichas.php?cat=' . $p['slug']; ?>
								<article class="gapi-prod-card" data-search="<?= e($p['title'] . ' ' . $p['subtitle'] . ' ' . $p['keywords']) ?>">
									<a href="<?= e($href) ?>" tabindex="-1"><img src="<?= e($p['img']) ?>" alt="<?= e($p['subtitle']) ?> FESTO" width="700" height="700" loading="lazy"></a>
									<h3><a href="<?= e($href) ?>"><?= e($p['title']) ?></a></h3>
									<p class="sub"><?= e($p['subtitle']) ?></p>
									<div class="gapi-prod-card-actions">
										<a class="gapi-btn gapi-btn-outline" href="<?= e($href) ?>">Ver detalles</a>
										<a class="gapi-btn gapi-btn-primary" href="<?= e(wa('Hola GAPI, quiero cotizar: ' . $p['title'] . ' (' . $p['subtitle'] . ').')) ?>" target="_blank" rel="noopener">Cotizar</a>
									</div>
								</article>
							<?php endforeach; ?>
							<p class="gapi-empty" id="gapiEmpty">No encontramos productos con ese nombre. <a href="<?= e(wa('Hola GAPI, busco un producto que no encontré en el sitio.')) ?>" target="_blank" rel="noopener">Pregúntanos por WhatsApp</a>.</p>
						</div>
					</div>
				</div>
			</section>

			<!-- CTA -->
			<section style="padding-bottom:72px">
				<div class="gapi-wrap">
					<div class="gapi-cta">
						<div>
							<h2>¿Necesitas ayuda para elegir?</h2>
							<p>Recibe asesoría técnica y una cotización a la medida de tu aplicación.</p>
						</div>
						<div class="gapi-cta-actions">
							<a class="gapi-btn gapi-btn-white" href="<?= e(wa('Hola GAPI, necesito asesoría técnica.')) ?>" target="_blank" rel="noopener"><?= icon('headset') ?> Solicitar asesoría</a>
							<a class="gapi-btn gapi-btn-sky" href="contacto.php"><?= icon('file') ?> Solicitar cotización</a>
						</div>
					</div>
				</div>
			</section>
		</div>

		<?php require 'partials/footer.php'; ?>
	</div>
	<?php require 'partials/scripts.php'; ?>
