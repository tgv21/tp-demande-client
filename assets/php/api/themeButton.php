<?php

session_start();

if(!isset($_SESSION['theme'])){
    $_SESSION['theme'] = 'light';
    echo json_encode([
        "theme" => true,
    ]);
    exit;
}

if($_SESSION['theme'] == 'light'){
    $_SESSION['theme'] = 'dark';
    echo json_encode([
        "theme" => false,
    ]);
    exit;
}

$_SESSION['theme'] = 'light';
echo json_encode([
    "theme" => true,
]);
exit;