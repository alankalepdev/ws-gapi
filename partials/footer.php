<?php
/** Footer GAPI: logo + descripción, empresa (enlaces) y contacto. */
$addr = $site['address'];
?>
<footer id="Footer" class="gapi-footer clearfix">
	<div class="gapi-wrap gapi-footer-grid">
		<div class="gapi-footer-brand">
			<a href="./" class="gapi-footer-logo"><img src="assets/images/gapi/gapi-logo-oficial.webp" alt="GAPI - Comercializadora de Equipos Automáticos GAPI, S.A. de C.V." width="440" height="200" loading="lazy"></a>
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
		<div class="gapi-footer-empresa">
			<h4>Empresa</h4>
			<p class="gapi-footer-lead">Especialistas en equipos y soluciones para la automatización industrial</p>
			<div class="gapi-footer-pills">
				<a href="about.php"><?= icon('users') ?> Nosotros</a>
				<a href="cursos.php"><?= icon('graduation') ?> Cursos</a>
				<a href="contacto.php#mensaje"><?= icon('file') ?> Cotizar</a>
				<a href="contacto.php"><?= icon('phone') ?> Contacto</a>
			</div>
		</div>
		<div>
			<h4>Información de Contacto</h4>
			<ul class="gapi-footer-contact">
				<li><?= icon('clock') ?><span><?= e($site['hours_display']) ?></span></li>
				<li><?= icon('map-pin') ?><a href="<?= e($site['map_url']) ?>" target="_blank" rel="noopener"><strong>Sucursal San Luis Potosí</strong><br><?= e($addr['street']) ?>, <?= e($addr['locality'] . ', ' . $addr['region']) ?>, C.P. <?= e($addr['postal']) ?></a></li>
				<li><?= icon('map-pin') ?><a href="<?= e($site['map_url_cdmx']) ?>" target="_blank" rel="noopener"><strong>Sucursal Ciudad de México</strong><br>Ver ubicación en Google Maps</a></li>
				<li><?= icon('phone') ?><a href="tel:<?= e(str_replace(' ', '', $site['phone'])) ?>"><?= e($site['phone_display']) ?></a></li>
				<li><?= icon('mail') ?><a href="mailto:<?= e($site['email']) ?>">Escribir un Email<br><small><?= e($site['email']) ?></small></a></li>
				<li><?= icon('truck') ?><span>Envíos a todo México</span></li>
			</ul>
			<a class="gapi-btn gapi-btn-primary gapi-footer-cta" href="<?= e(wa('Hola GAPI, quiero hablar con un asesor.')) ?>" target="_blank" rel="noopener"><?= icon('user') ?> Hablar con un Asistente</a>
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
