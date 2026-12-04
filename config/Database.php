<?php

class Database

{
    private string $host;
    private string $dbname;
    private string $username;
    private string $password;

    public function __construct()
    {
        $this->host = getenv('DB_HOST') ?: '127.0.0.1';
        $this->dbname = getenv('DB_NAME') ?: 'dblibreria';
        $this->username = getenv('DB_USER') ?: 'bookmanager';
        $this->password = getenv('DB_PASS') ?: '';
    }

    public function conectar(): PDO
    {
        try {
            return new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4",
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch (PDOException $e) {
            error_log($e->getMessage());

            throw new RuntimeException(
                "Error al conectar con la base de datos."
            );
        }
    }
}