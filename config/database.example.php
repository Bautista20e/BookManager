<?php

class Database
{
    private string $host = "localhost";
    private string $database = "nombre_base_datos";
    private string $username = "usuario";
    private string $password = "contraseña";

    public function getConnection(): PDO
    {
        $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->database . ";charset=utf8mb4";

        $connection = new PDO($dsn, $this->username, $this->password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);

        return $connection;
    }
}