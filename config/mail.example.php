<?php

/**
 * Plantilla de configuración SMTP para el formulario de contacto.
 *
 * Copia este archivo como mail.php (mismo directorio) y completa los
 * valores reales. mail.php NO se versiona (ver .gitignore).
 */

return [
	'host'       => 'smtp.tu-hosting.com',
	'port'       => 465,
	'encryption' => 'ssl', // 'ssl' (puerto 465) o 'tls' (puerto 587)
	'username'   => 'contacto@gapi.mx',
	'password'   => '',
	'from_email' => 'contacto@gapi.mx',
	'from_name'  => 'GAPI',
	'to_email'   => 'contacto@gapi.mx',
	'to_name'    => 'GAPI',
];
