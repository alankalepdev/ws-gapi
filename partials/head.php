<?php require_once __DIR__ . '/helpers.php'; ?>
<!DOCTYPE html>
<html class="no-js" lang="es-MX">

<head>
	<!-- Basic Page Needs -->
	<meta charset="utf-8">
	<title><?= e($page_title ?? $site['name']) ?></title>
	<meta name="description" content="<?= e($page_description ?? $site['description']) ?>">
	<meta name="author" content="<?= e($site['legal_name']) ?>">
	<?php require __DIR__ . '/seo.php'; ?>
	<!-- Content Security Policy -->
	<meta http-equiv="Content-Security-Policy" content="font-src 'self' data: https://fonts.googleapis.com https://fonts.gstatic.com https://cdn.jsdelivr.net;">
	<!-- Mobile Specific Metas -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- Favicons -->
	<link rel="shortcut icon" href="assets/images/gapi/favicon.ico">
	<link rel="icon" type="image/png" sizes="32x32" href="assets/images/gapi/favicon-32.png">
	<link rel="icon" type="image/png" sizes="192x192" href="assets/images/gapi/favicon-192.png">
	<link rel="apple-touch-icon" href="assets/images/gapi/favicon-192.png">
	<!-- FONTS -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
	<!-- Bootstrap core CSS -->
	<link href="assets/css/bootstrap.min.css" rel="stylesheet">
	<!--CSS -->
	<link rel='stylesheet' href='assets/css/structure.css'>
	<link rel='stylesheet' href='assets/css/corporation2.css'>
	<!-- Swiper Slider -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11.1.14/swiper-bundle.min.css">
	<!-- Estilos GAPI -->
	<link rel="stylesheet" href="assets/css/custom.css?v=<?= @filemtime(__DIR__ . '/../assets/css/custom.css') ?: time() ?>">
	<?= $page_extra_css ?? '' ?>
</head>
