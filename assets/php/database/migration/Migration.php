<?php

interface Migration{
    public static function initRepository(PDO $pdo): void;
}