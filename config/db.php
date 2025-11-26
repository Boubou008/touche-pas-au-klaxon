<?php
declare(strict_types=1);

function getPDO(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        // ICI on met le bon nom de base :
        $dsn = 'mysql:host=localhost;dbname=touche-pas-au-klaxon;charset=utf8mb4';
        $user = 'root';   // adapte si besoin
        $pass = '';       // adapte si besoin

        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
    }

    return $pdo;
}
