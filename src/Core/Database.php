<?php
class Database implements TransactionManagerInterface
{
    private PDO $pdo;

    public function __construct(string $host = 'localhost', string $db = 'recuplay', string $user = 'root', string $pass = '')
    {
        $this->pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    public function pdo(): PDO { return $this->pdo; }

    public function jalankan(callable $aksi): mixed
    {
        $this->pdo->beginTransaction();
        try {
            $hasil = $aksi();
            $this->pdo->commit();
            return $hasil;
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }
}
