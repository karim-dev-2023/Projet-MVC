<?php

class Model
{
    protected static $db;

    public function __construct()
    {
        if (!self::$db) {

            $config = require __DIR__ . '/../config/database.php';

            try {
                self::$db = new PDO(
                    "mysql:host={$config['host']};dbname={$config['dbname']};charset=utf8",
                    $config['user'],
                    $config['password'],
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                    ]
                );
            } catch (PDOException $e) {
                die("Erreur BDD: " . $e->getMessage());
            }
        }
    }
}
