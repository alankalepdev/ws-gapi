<?php
/**
 * Header GAPI: barra superior de contacto + barra principal (logo, menú, CTA).
 * Conserva la estructura del tema (#Top_bar, #menu, .responsive-menu-toggle)
 * para que sigan funcionando el header sticky y el menú móvil (Side_slide).
 */
$nav = [
	'index'    => ['./',           'Inicio'],
	'about'    => ['about.php',    'Nosotros'],
	'equipos'  => ['equipos.php',  'Productos'],
	'cursos'   => ['cursos.php',   'Cursos'],
	'contacto' => ['contacto.php', 'Contacto'],
];
?>
<div id="Header_wrapper">
	<div class="gapi-topbar">
		<div class="gapi-wrap gapi-topbar-inner">
			<div class="gapi-topbar-left">
				<a href="tel:<?= e(str_replace(' ', '', $site['phone'])) ?>"><?= icon('phone') ?><span><?= e($site['phone_display']) ?></span></a>
				<a href="mailto:<?= e($site['email']) ?>"><?= icon('mail') ?><span><?= e($site['email']) ?></span></a>
				<span class="gapi-topbar-hide-sm"><?= icon('truck') ?><span>Envíos a todo México</span></span>
			</div>
			<a class="gapi-topbar-wa" href="<?= e(wa('Hola GAPI, necesito ayuda.')) ?>" target="_blank" rel="noopener"><span class="gapi-topbar-hide-sm">¿Necesitas ayuda? Escríbenos por WhatsApp</span><?= icon('whatsapp') ?></a>
		</div>
	</div>
	<header id="Header">
		<div id="Top_bar">
			<div class="row">
				<div class="column one">
					<div class="top_bar_left clearfix">
						<div class="logo">
							<a id="logo" href="./" title="<?= e($site['legal_name']) ?>" data-height="64" data-padding="14">
								<img class="logo-main scale-with-grid" src="<?= e($site['logo']) ?>" data-height="64" alt="GAPI – Comercializadora de Equipos Automáticos" width="343" height="167">
								<img class="logo-sticky scale-with-grid" src="<?= e($site['logo']) ?>" data-height="64" alt="GAPI" width="343" height="167">
								<img class="logo-mobile scale-with-grid" src="<?= e($site['logo']) ?>" data-height="64" alt="GAPI" width="343" height="167">
								<img class="logo-mobile-sticky scale-with-grid" src="<?= e($site['logo']) ?>" data-height="64" alt="GAPI" width="343" height="167">
							</a>
						</div>
						<div class="menu_wrapper">
							<nav id="menu">
								<ul id="menu-main-menu" class="menu menu-main">
									<?php foreach ($nav as $id => [$href, $label]): ?>
										<li data-page="<?= $id ?>"><a href="<?= $href ?>"><span><?= $label ?></span></a></li>
									<?php endforeach; ?>
								</ul>
							</nav>
							<a class="responsive-menu-toggle" href="#" aria-label="Abrir menú"><i class="icon-menu-fine"></i></a>
						</div>
						<div class="gapi-header-cta">
							<?php if (($page_id ?? '') === 'cursos'): $login = $site['cursos_login'] ?? ''; ?>
								<a class="gapi-btn gapi-btn-navy" href="<?= e($login ?: wa('Hola GAPI, quiero acceder a mis cursos.')) ?>"<?= $login ? '' : ' target="_blank" rel="noopener"' ?>><?= icon('user') ?> Mi aprendizaje</a>
							<?php else: ?>
								<a class="gapi-btn gapi-btn-primary" href="<?= e(wa('Hola GAPI, quiero solicitar una cotización.')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Cotiza por WhatsApp</a>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?= $page_header_extra ?? '' ?>
	</header>
</div>
