<?php

declare(strict_types=1);

abstract class BaseModel
{
    protected PDO $db;

    public function __construct(?PDO $db = null)
    {
        if ($db !== null) {
            $this->db = $db;
            return;
        }

        global $config;
        $database = $config['database'];

        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            $database['host'],
            $database['dbname'],
            $database['charset']
        );

        $this->db = new PDO($dsn, $database['username'], $database['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    public function testConnection(): bool
    {
        $statement = $this->db->query('SELECT 1');
        return (int) $statement->fetchColumn() === 1;
    }
}
