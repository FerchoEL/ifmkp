<?php
require_once(__DIR__ . "/bootstrap/app.php");

Auth::requireAuth();

header("Location: ubicacion.php", true, 302);
exit;
