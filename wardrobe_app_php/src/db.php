<?php

//POLACZENIE Z BAZA DANYCH

/*
//konfiguracja dla serwera 
function db(): PDO {
    static $pdo = null;
    if ($pdo !== null) return $pdo;

    $host = 'mysql-int.local.uwr.edu.pl'; 
    $db   = 'wardrobe_app'; 
    $user = 'user24'; 
    $pass = 'ZtRtiGjQ';                   
    $charset = 'utf8mb4';

    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $pdo = new PDO($dsn, $user, $pass, $options);
    } catch (PDOException $e) {
        die("Błąd połączenia z bazą danych: " . $e->getMessage());
    }

    return $pdo;
}

*/
function db(): PDO {
    static $pdo = null;
    if ($pdo !== null) return $pdo;

    $host = '127.0.0.1';
    $db   = 'wardrobe_app';
    $user = 'root';
    $pass = ''; // tu haslo jakbym ustalila
    $charset = 'utf8mb4';

    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    $pdo = new PDO($dsn, $user, $pass, $options);
    return $pdo;
}
