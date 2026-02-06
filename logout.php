<?php

declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', '1');

session_start();

// Cargar configuración mínima (nombre de la app)
if (!file_exists(__DIR__ . '/includes/config.php')) {
	$appName = 'GestionAdmin';
} else {
	$cfg = require __DIR__ . '/includes/config.php';
	$appName = is_array($cfg) && isset($cfg['app']['name']) ? $cfg['app']['name'] : 'GestionAdmin';
}

$message = '';

if (isset($_SESSION) && !empty($_SESSION)) {
	// Limpiar datos de sesión
	$_SESSION = [];

	// Eliminar cookie de sesión
	if (ini_get('session.use_cookies')) {
		$params = session_get_cookie_params();
		setcookie(session_name(), '', time() - 42000,
			$params['path'], $params['domain'], $params['secure'], $params['httponly']
		);
	}

	// Destruir sesión
	session_destroy();

	$message = 'Sesión cerrada correctamente.';
} else {
	$message = 'No hay sesión activa.';
}

?><!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?= htmlspecialchars($appName) ?> | Logout</title>
	<link rel="stylesheet" href="assets/styles.css">
</head>
<body class="login">
<div class="login__panel">
	<div class="login__brand">
		<span>GA</span>
		<div>
			<h1>Gestion Admin</h1>
			<p>Acceso al sistema de mantenimiento</p>
		</div>
	</div>
	<h2>Hasta pronto</h2>
	<p class="muted"><?= htmlspecialchars($message) ?></p>

	<div style="display:flex;gap:8px;align-items:center;justify-content:center;margin-top:12px;">
		<a class="pill pill--primary" href="login.php">Volver al login</a>
		<a class="pill" href="index.php">Ir al inicio</a>
	</div>

</div>
</body>
</html>

