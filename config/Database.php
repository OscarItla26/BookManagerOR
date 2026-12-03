
<?php

class Database
{
    private array $config;

    public function __construct()
    {
        $this->config = [
            'host' => getenv('DB_HOST') ?: '127.0.0.1',
            'database' => getenv('DB_NAME') ?: 'bookmanager',
            'username' => getenv('DB_USER') ?: 'root',
            'password' => getenv('DB_PASSWORD') ?: ''
        ];

        $localConfig = __DIR__ . '/database.local.php';

        if (file_exists($localConfig)) {
            $settings = require $localConfig;

            if (is_array($settings)) {
                $this->config = array_merge($this->config, $settings);
            }
        }
    }

    public function connect(): PDO
    {
        try {
            $connection = new PDO(
                "mysql:host={$this->config['host']};dbname={$this->config['database']};charset=utf8mb4",
                $this->config['username'],
                $this->config['password'],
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
