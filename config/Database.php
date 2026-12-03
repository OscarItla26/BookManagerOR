
<?php

class Database
{
    private string $host = '127.0.0.1';
    private string $database = 'bookmanager';
    private string $username = 'root';
    private string $password = '';

    public function connect(): PDO
    {
        try {
            $connection = new PDO(
                "mysql:host={$this->host};dbname={$this->database};charset=utf8mb4",
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );

            return $connection;

        } catch (PDOException $e) {
            error_log('Error de conexión a la base de datos: ' . $e->getMessage());

            throw new RuntimeException(
                'No fue posible conectar con la base de datos.'
            );
        }
    }
}
