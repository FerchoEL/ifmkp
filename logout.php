<?php

require_once __DIR__ . '/bootstrap/app.php';

Auth::logout();

header('Location: index.php');
exit;
