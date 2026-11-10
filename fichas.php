<?php
/**
 * Detalle de producto: fichas.php?cat=slug  (datos en data/productos.php)
 * Si existe un PDF en assets/fichas-tecnicas/{slug}.pdf se muestra el botón de descarga.
 */
require_once __DIR__ . '/partials/helpers.php';

$slug     = $_GET['cat'] ?? '';
$producto = null;
foreach ($productos as $p) {
	if ($p['slug'] === $slug) { $producto = $p; break; }
}
if (!$producto) {
	header('Location: equipos.php', true, 301);
	exit;
}

$pdf = 'assets/fichas-tecnicas/' . $producto['slug'] . '.pdf';
$pdf = is_file(__DIR__ . '/' . $pdf) ? $pdf : null;

$page_title       = $producto['title'] . ' FESTO | GAPI – Distribuidor Oficial';
$page_description = $producto['desc'];
$page_path        = 'fichas.php?cat=' . rawurlencode($producto['slug']);
$page_breadcrumb  = [['Productos', 'equipos.php'], [$producto['title'], $page_path]];
$page_og_image    = $producto['img'];
$page_schema      = [[
	'@type'       => 'Product',
	'name'        => $producto['title'] . ' – ' . $producto['subtitle'],
	'description' => $producto['desc'],
	'image'       => rtrim($site['url'], '/') . '/' . $producto['img'],
	'brand'       => ['@type' => 'Brand', 'name' => 'FESTO'],
	'category'    => $producto['title'],
]];
$page_body_class  = require __DIR__ . '/partials/body-class.php';
$page_id          = 'equipos';
$page_header_extra = '';

$otros = array_values(array_filter($productos, fn($p) => $p['slug'] !== $producto['slug']));
$otros = array_slice($otros, 0, 4);

require 'partials/head.php';
?>

<body class="<?= $page_body_class ?>" data-page="<?= $page_id ?>">
	<div id="Wrapper">
		<?php require 'partials/header.php'; ?>

		<div id="Content">
			<div class="gapi-bg-soft">
				<div class="gapi-wrap">
					<nav class="gapi-breadcrumb" aria-label="Ruta">
						<a href="./"><?= icon('home') ?> Inicio</a><span>/</span>
						<a href="equipos.php">Productos</a><span>/</span>
						<strong><?= e($producto['title']) ?></strong>
					</nav>
				</div>
			</div>

			<section class="gapi-section gapi-bg-soft" style="padding-top:20px">
				<div class="gapi-wrap gapi-detail">
					<div class="gapi-detail-img">
						<img src="<?= e($producto['img']) ?>" alt="<?= e($producto['subtitle']) ?> FESTO" width="700" height="700">
					</div>
					<div>
						<div class="gapi-festo-chip"><img src="assets/images/gapi/festo-official-partner.webp" alt="FESTO Official Partner" width="900" height="80"></div>
						<h1><?= e($producto['title']) ?></h1>
						<p class="sub"><?= e($producto['subtitle']) ?></p>
						<p class="desc"><?= e($producto['desc']) ?></p>

						<h2>Características</h2>
						<ul class="gapi-checks" style="margin-top:0">
							<?php foreach ($producto['features'] as $f): ?>
								<li style="font-weight:600"><?= icon('check') ?> <?= e($f) ?></li>
							<?php endforeach; ?>
						</ul>

						<h2>Aplicaciones</h2>
						<div class="gapi-chips">
							<?php foreach ($producto['apps'] as $a): ?><span><?= e($a) ?></span><?php endforeach; ?>
						</div>

						<div class="gapi-detail-actions">
							<a class="gapi-btn gapi-btn-primary" href="<?= e(wa('Hola GAPI, quiero cotizar: ' . $producto['title'] . ' (' . $producto['subtitle'] . ').')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Cotizar por WhatsApp</a>
							<a class="gapi-btn gapi-btn-outline" href="contacto.php"><?= icon('file') ?> Solicitar cotización</a>
							<?php if ($pdf): ?>
								<a class="gapi-btn gapi-btn-navy" href="<?= e($pdf) ?>" target="_blank" rel="noopener"><?= icon('book') ?> Ficha técnica (PDF)</a>
							<?php else: ?>
								<a class="gapi-btn gapi-btn-navy" href="<?= e(wa('Hola GAPI, ¿me pueden compartir la ficha técnica de ' . $producto['title'] . '?')) ?>" target="_blank" rel="noopener"><?= icon('book') ?> Solicitar ficha técnica</a>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</section>

			<!-- Otros productos -->
			<section class="gapi-section">
				<div class="gapi-wrap">
					<div class="gapi-title-line"><h2 class="gapi-title">Otros productos FESTO</h2></div>
					<div class="gapi-cat-grid" style="grid-template-columns:repeat(4,1fr)">
						<?php foreach ($otros as $o): ?>
							<a class="gapi-cat-card" href="fichas.php?cat=<?= e($o['slug']) ?>">
								<img src="<?= e($o['img']) ?>" alt="<?= e($o['subtitle']) ?>" width="700" height="700" loading="lazy">
								<div class="gapi-cat-card-foot"><span><?= e($o['title']) ?></span><?= icon('chevron-right') ?></div>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
			</section>

			<section style="padding-bottom:72px">
				<div class="gapi-wrap">
					<div class="gapi-cta">
						<div class="gapi-cta-icon"><?= icon('headset') ?></div>
						<div>
							<h2>¿Necesitas ayuda para elegir?</h2>
							<p>Recibe asesoría técnica y una cotización a la medida de tu aplicación.</p>
						</div>
						<div class="gapi-cta-actions">
							<a class="gapi-btn gapi-btn-sky" href="<?= e(wa('Hola GAPI, necesito asesoría sobre ' . $producto['title'] . '.')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Solicitar asesoría</a>
						</div>
					</div>
				</div>
			</section>
		</div>

		<?php require 'partials/footer.php'; ?>
	</div>
	<?php require 'partials/scripts.php'; ?>
