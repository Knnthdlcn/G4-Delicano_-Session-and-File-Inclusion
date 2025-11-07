<?php
// Simple Database wrapper around PDO using existing api/db.php get_pdo helper
require_once __DIR__ . '/../api/db.php';

class Database {
    private $pdo;

    public function __construct() {
        $this->pdo = get_pdo();
    }

    public function fetchAll(string $sql, array $params = []): array {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function fetchOne(string $sql, array $params = []): ?array {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $res = $stmt->fetch();
        return $res === false ? null : $res;
    }

    public function query(string $sql, array $params = []): bool {
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    public function lastInsertId(): string {
        return $this->pdo->lastInsertId();
    }
}

?>
