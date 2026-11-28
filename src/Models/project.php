<?php
declare(strict_types=1);
namespace App\Models;

use App\Config\Database;

final class Project {
    public static function all(): array {
        return Database::pdo()->query("
            SELECT * FROM projects
            ORDER BY created_at DESC
        ")->fetchAll();
    }

    public static function find(int $id): ?array {
        $stmt = Database::pdo()->prepare('SELECT * FROM projects WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function create(array $d): int {
        $stmt = Database::pdo()->prepare('
            INSERT INTO projects (title, student, status, description)
            VALUES (:title, :student, :status, :description)
        ');
        $stmt->execute($d);
        return (int)Database::pdo()->lastInsertId();
    }

    public static function update(int $id, array $d): int {
        $stmt = Database::pdo()->prepare('
            UPDATE projects
            SET title = :title, student = :student, status = :status, description = :description
            WHERE id = :id
        ');
        $stmt->execute($d + [':id' => $id]);
        return $stmt->rowCount();
    }

    public static function delete(int $id): int {
        $stmt = Database::pdo()->prepare('DELETE FROM projects WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount();
    }

    public static function counts(): array {
        return Database::pdo()->query("
            SELECT COUNT(*)                  AS total,
                   SUM(status = 'active')    AS active,
                   SUM(status = 'completed') AS completed,
                   SUM(status = 'pending')   AS pending
            FROM projects
        ")->fetch();
    }
}