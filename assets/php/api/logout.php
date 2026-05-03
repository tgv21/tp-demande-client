<?php

require_once __DIR__ . '/../template/database.php';

session_start();

if(isset($_SESSION['email'])){
    unset($_SESSION['email']);
}

header('Location: /');
exit;