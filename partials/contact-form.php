<?php
/**
 * Formulario de contacto reutilizable (Contacto y Nosotros). Envía a send_mail.php por AJAX.
 * $form_compact = true muestra el formulario sin etiquetas (solo placeholders).
 * $form_select  = true agrega el selector "¿En qué podemos ayudarte?".
 */
$form_compact = $form_compact ?? false;
$form_select  = $form_select ?? false;
$lbl = fn(string $for, string $text) => $form_compact ? '' : '<label for="' . $for . '">' . $text . '</label>';
?>
<div class="gapi-form-wrap" data-gapi-form>
	<form class="gapi-form" method="post" action="send_mail.php" novalidate>
		<input type="text" name="website" autocomplete="off" tabindex="-1" class="gapi-sr-only" aria-hidden="true">
		<div><?= $lbl('f-name', 'Nombre completo') ?><input id="f-name" type="text" name="Name" placeholder="Nombre completo" required maxlength="80" autocomplete="name"></div>
		<div><?= $lbl('f-company', 'Empresa') ?><input id="f-company" type="text" name="Company" placeholder="Empresa" maxlength="80" autocomplete="organization"></div>
		<div><?= $lbl('f-email', 'Correo electrónico') ?><input id="f-email" type="email" name="Email" placeholder="Correo electrónico" required maxlength="100" autocomplete="email"></div>
		<div><?= $lbl('f-phone', 'Teléfono') ?><input id="f-phone" type="tel" name="Phone" placeholder="Teléfono" maxlength="25" autocomplete="tel"></div>
		<?php if ($form_select): ?>
			<div class="full"><?= $lbl('f-topic', '¿En qué podemos ayudarte?') ?>
				<select id="f-topic" name="Topic">
					<option value="">¿En qué podemos ayudarte?</option>
					<option>Cotización de productos</option>
					<option>Asesoría técnica</option>
					<option>Proyecto especial</option>
					<option>Mantenimiento</option>
					<option>Otro</option>
				</select>
			</div>
		<?php endif; ?>
		<div class="full"><?= $lbl('f-msg', 'Mensaje') ?><textarea id="f-msg" name="Message" placeholder="<?= $form_select ? 'Cuéntanos sobre tu proyecto...' : 'Mensaje' ?>" required maxlength="6000" rows="4"></textarea></div>
		<button class="gapi-btn gapi-btn-primary" type="submit"><?= icon('send') ?> <span>Enviar mensaje</span></button>
		<p class="gapi-form-note"><?= icon('lock') ?> Tu información será utilizada únicamente para responder tu consulta.</p>
	</form>
	<div class="gapi-form-msg is-ok"><?= icon('badge') ?><h3>¡Mensaje enviado!</h3><p>Gracias, uno de nuestros especialistas te contactará pronto.</p></div>
	<div class="gapi-form-msg is-error"><?= icon('zap') ?><h3>No pudimos enviar tu mensaje</h3><p class="gapi-form-err">Intenta de nuevo o escríbenos por WhatsApp.</p></div>
</div>
