<?php
/**
 * Hero fijo de Inicio.
 * Banner diseñado (1600×900): logo FESTO + productos ya vienen en la imagen.
 * El texto se monta sobre la zona blanca de la izquierda (≈30 % del ancho).
 * Para cambiar la imagen: reemplaza assets/images/gapi/banners/inicio-web-banner-gapi(.webp / -960.webp).
 */
$hero = [
	'img'    => 'assets/images/gapi/banners/inicio-web-banner-gapi.webp',
	'img_sm' => 'assets/images/gapi/banners/inicio-web-banner-gapi-960.webp',
	'alt'    => 'FESTO Official Partner: cilindros DNC y DSNU, ejes eléctricos, preparación de aire, MFH, multiplicadores, sensores, generadores de vacío, ventosas y VUVG',
	'tag'    => 'Distribuidor oficial',
	'title'  => 'Automatización industrial con <span>tecnología FESTO</span>',
	'desc'   => 'Productos de alta rotación, soluciones especiales y asesoría técnica para maximizar tu productividad.',
	'btns'   => [['Explorar catálogo', 'equipos.php', 'gapi-btn-sky', 'book'], ['Solicitar cotización', 'contacto.php', 'gapi-btn-navy', 'file']],
];
?>
<section class="gapi-hero" aria-label="Destacados">
	<div class="gapi-slide gapi-slide--banner">
		<img class="gapi-slide-banner-img" src="<?= e($hero['img']) ?>" srcset="<?= e($hero['img_sm']) ?> 960w, <?= e($hero['img']) ?> 1600w" sizes="100vw" alt="<?= e($hero['alt']) ?>" width="1600" height="900" fetchpriority="high">
		<div class="gapi-slide-panel">
			<span class="gapi-slide-tag gapi-slide-anim"><?= e($hero['tag']) ?></span>
			<h1 class="gapi-slide-title gapi-slide-anim"><?= $hero['title'] ?></h1>
			<p class="gapi-slide-desc gapi-slide-anim"><?= e($hero['desc']) ?></p>
			<div class="gapi-slide-btns gapi-slide-anim">
				<?php foreach ($hero['btns'] as [$label, $href, $cls, $ico]): ?>
					<a class="gapi-btn <?= $cls ?>" href="<?= e($href) ?>"><?= icon($ico) ?> <?= e($label) ?></a>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
