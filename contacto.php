<?php
require_once __DIR__ . '/partials/helpers.php';

$addr             = $site['address'];
$page_title       = 'Contacto y Cotizaciones | GAPI – Automatización Industrial';
$page_description = 'Contacta a GAPI para cotizaciones, asesoría técnica y proyectos de automatización con tecnología FESTO. Tel. ' . $site['phone_display'] . ', ' . $site['email'] . '. San Luis Potosí, envíos a todo México.';
$page_breadcrumb  = [['Contacto', 'contacto.php']];
$page_body_class  = require __DIR__ . '/partials/body-class.php';
$page_id          = 'contacto';
$page_has_form    = true;
$page_header_extra = '';

$tel = 'tel:' . str_replace(' ', '', $site['phone']);
$contact_items = [
	['phone',    'Teléfono',          '<b>' . e($site['phone_display']) . '</b><span>' . e($site['hours_display']) . '</span>', $tel, false],
	['mail',     'Correo electrónico', '<b>' . e($site['email']) . '</b><span>Respondemos a la brevedad</span>', 'mailto:' . $site['email'], false],
	['map-pin',  'Dirección',         '<span>' . e($addr['street']) . ',<br>' . e($addr['locality'] . ', ' . $addr['region']) . ', México, C.P. ' . e($addr['postal']) . '</span>', $site['map_url'], true],
	['clock',    'Horario',           '<span>' . e($site['hours_display']) . '<br>' . e($site['support']) . '</span>', null, false],
	['whatsapp', 'WhatsApp',          '<b>' . e($site['whatsapp_display']) . '</b><span>Escríbenos directamente por WhatsApp</span>', wa('Hola GAPI, quiero información.'), true],
];
$beneficios = [
	['headset', 'Atención personalizada', 'Te acompañamos en cada etapa de tu proyecto.'],
	['zap',     'Respuesta rápida',       'Cotizaciones y respuestas en el menor tiempo posible.'],
	['gear',    'Asesoría técnica',       'Especialistas en soluciones de automatización industrial.'],
	['map',     'Cobertura nacional',     'Envíos a todo México con aliados logísticos confiables.'],
];

require 'partials/head.php';
?>

<body class="<?= $page_body_class ?>" data-page="<?= $page_id ?>">
	<div id="Wrapper">
		<?php require 'partials/header.php'; ?>

		<div id="Content">
			<!-- Banner -->
			<section class="gapi-dark-hero">
				<div class="gapi-dark-hero-bg" style="background-image:url('assets/images/gapi/banners/contacto-asesor.webp')" role="img" aria-label="Asesor de GAPI atendiendo una cotización"></div>
				<div class="gapi-wrap">
					<h1>Contáctanos</h1>
					<p>Estamos listos para ayudarte con cotizaciones, asesoría técnica y proyectos de automatización.</p>
					<a class="gapi-btn gapi-btn-white" href="#mensaje"><?= icon('file') ?> Solicitar cotización</a>
				</div>
			</section>

			<!-- Formulario + datos -->
			<section class="gapi-section gapi-bg-soft" id="mensaje">
				<div class="gapi-wrap">
					<div class="gapi-contact-split">
						<div class="gapi-card">
							<div class="gapi-form-head">
								<?= icon('mail-open') ?>
								<div>
									<h2>Envíanos un mensaje</h2>
									<p>Completa el formulario y uno de nuestros especialistas te contactará.</p>
								</div>
							</div>
							<?php $form_compact = false; $form_select = false; require 'partials/contact-form.php'; ?>
						</div>

						<div class="gapi-contact-list">
							<?php foreach ($contact_items as [$ico, $label, $html, $href, $blank]): ?>
								<?php if ($href): ?>
									<a class="gapi-contact-item" href="<?= e($href) ?>"<?= $blank ? ' target="_blank" rel="noopener"' : '' ?>>
								<?php else: ?>
									<div class="gapi-contact-item">
								<?php endif; ?>
									<?= icon($ico) ?>
									<div><strong><?= e($label) ?></strong><?= $html ?></div>
									<?= $href ? icon('chevron-right') : '' ?>
								<?= $href ? '</a>' : '</div>' ?>
							<?php endforeach; ?>
						</div>
					</div>

					<div class="gapi-benefits" style="margin-top:32px">
						<?php foreach ($beneficios as [$ico, $t, $d]): ?>
							<div class="gapi-benefit">
								<div class="gapi-benefit-icon"><?= icon($ico) ?></div>
								<div><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div>
							</div>
						<?php endforeach; ?>
					</div>

					<div class="gapi-location" style="margin-top:32px">
						<div class="gapi-map-stack">
							<div class="gapi-map-card">
								<div class="gapi-map-info">
									<h3><?= icon('map-pin') ?> Sucursal San Luis Potosí</h3>
									<p>Visítanos en nuestras oficinas o escríbenos para agendar una cita.</p>
									<address><?= e($addr['street']) ?>,<br><?= e($addr['locality'] . ', ' . $addr['region']) ?>, México, C.P. <?= e($addr['postal']) ?></address>
									<a class="gapi-btn gapi-btn-outline gapi-btn-sm" href="<?= e($site['map_url']) ?>" target="_blank" rel="noopener"><?= icon('navigation') ?> Cómo llegar</a>
								</div>
								<iframe src="<?= e($site['map_embed']) ?>" title="Mapa de la sucursal San Luis Potosí de GAPI" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
							</div>
							<div class="gapi-map-card">
								<div class="gapi-map-info">
									<h3><?= icon('map-pin') ?> Sucursal Ciudad de México</h3>
									<p>También te atendemos en nuestra sucursal de la zona metropolitana de la Ciudad de México.</p>
									<a class="gapi-btn gapi-btn-outline gapi-btn-sm" href="<?= e($site['map_url_cdmx']) ?>" target="_blank" rel="noopener"><?= icon('navigation') ?> Cómo llegar</a>
								</div>
								<iframe src="<?= e($site['map_embed_cdmx']) ?>" title="Mapa de la sucursal Ciudad de México de GAPI" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
							</div>
						</div>
						<div class="gapi-wa-card">
							<div class="gapi-wa-card-head">
								<?= icon('whatsapp') ?>
								<div>
									<h3>¿Prefieres WhatsApp?</h3>
									<p>Escríbenos y obtén atención inmediata.</p>
								</div>
							</div>
							<a class="gapi-btn gapi-btn-white" href="<?= e(wa('Hola GAPI, quiero información.')) ?>" target="_blank" rel="noopener">Abrir WhatsApp <?= icon('external') ?></a>
						</div>
					</div>
				</div>
			</section>
		</div>

		<?php require 'partials/footer.php'; ?>
	</div>
	<?php require 'partials/scripts.php'; ?>
