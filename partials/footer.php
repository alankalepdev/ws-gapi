<?php
/** Footer GAPI: logo + descripción, enlaces, productos y contacto. */
$addr = $site['address'];
?>
<footer id="Footer" class="gapi-footer clearfix">
	<div class="gapi-wrap gapi-footer-grid">
		<div class="gapi-footer-brand">
			<a href="./" class="gapi-footer-logo"><img src="<?= e($site['logo']) ?>" alt="GAPI" width="343" height="167" loading="lazy"></a>
			<p>Soluciones y equipos de automatización industrial para impulsar la eficiencia y productividad de tu empresa.</p>
			<div class="gapi-footer-festo"><span>Distribuidor Oficial</span><img src="assets/images/gapi/festo-official-partner.webp" alt="FESTO Official Partner" width="900" height="80" loading="lazy"></div>
			<?php if (!empty($site['social'])): ?>
				<div class="gapi-footer-social">
					<?php foreach ($site['social'] as $net => $url): ?>
						<a href="<?= e($url) ?>" target="_blank" rel="noopener" aria-label="<?= e(ucfirst($net)) ?>"><?= e(strtoupper(substr($net, 0, 2))) ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
		<div>
			<h4>Enlaces rápidos</h4>
			<ul>
				<li><a href="./">Inicio</a></li>
				<li><a href="about.php">Nosotros</a></li>
				<li><a href="equipos.php">Productos</a></li>
				<li><a href="contacto.php">Contacto</a></li>
			</ul>
		</div>
		<div>
			<h4>Productos</h4>
			<ul>
				<?php foreach (array_slice($productos, 0, 6) as $p): ?>
					<li><a href="fichas.php?cat=<?= e($p['slug']) ?>"><?= e($p['title']) ?></a></li>
				<?php endforeach; ?>
				<li><a href="equipos.php">Ver todos</a></li>
			</ul>
		</div>
		<div>
			<h4>Contacto</h4>
			<ul class="gapi-footer-contact">
				<li><?= icon('phone') ?><a href="tel:<?= e(str_replace(' ', '', $site['phone'])) ?>"><?= e($site['phone_display']) ?></a></li>
				<li><?= icon('mail') ?><a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a></li>
				<li><?= icon('map-pin') ?><a href="<?= e($site['map_url']) ?>" target="_blank" rel="noopener"><?= e($addr['street']) ?>,<br><?= e($addr['locality'] . ', ' . $addr['region']) ?>, México, C.P. <?= e($addr['postal']) ?></a></li>
				<li><?= icon('clock') ?><span><?= e($site['hours_display']) ?></span></li>
				<li><?= icon('truck') ?><span>Envíos a todo México</span></li>
			</ul>
		</div>
	</div>
	<div class="gapi-footer-copy">
		<div class="gapi-wrap">
			<span>&copy; <?= date('Y') ?> GAPI – <?= e($site['legal_name']) ?> Todos los derechos reservados.</span>
			<a target="_blank" rel="noopener" href="https://alankalepdev.com">By AlanKalepDev</a>
		</div>
	</div>
	<a id="back_to_top" class="footer_button" href="#" aria-label="Volver arriba"><i class="icon-up-open-big"></i></a>
</footer>
<a class="gapi-wa-float" href="<?= e(wa('Hola GAPI, quiero información.')) ?>" target="_blank" rel="noopener" aria-label="Escríbenos por WhatsApp"><?= icon('whatsapp') ?></a>
