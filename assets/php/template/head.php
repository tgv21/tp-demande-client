<?php

session_start();

require_once __DIR__ . '/database.php';

if($lang !== 'en') $lang = 'fr';
$theme = $_SESSION['theme'] ?? null;

require_once __DIR__ . '/doctype.php';

require_once __DIR__ . '/navbar.php';