<?php
class User {
    public static function findById(string $id): ?array {
        return Database::fetch(
            "SELECT * FROM users WHERE id = ? AND deleted_at IS NULL", [$id]
        );
    }

    public static function findByEmail(string $email): ?array {
        return Database::fetch(
            "SELECT * FROM users WHERE email = ? AND deleted_at IS NULL", [$email]
        );
    }

    public static function create(array $data): void {
        Database::query(
            "INSERT INTO users (id, name, email, password_hash, role, status)
             VALUES (:id, :name, :email, :password_hash, :role, :status)",
            $data
        );
    }

    public static function update(string $id, array $data): void {
        $sets = implode(', ', array_map(fn($k) => "`$k` = :$k", array_keys($data)));
        $data['id'] = $id;
        Database::query("UPDATE users SET $sets WHERE id = :id", $data);
    }

    public static function softDelete(string $id): void {
        Database::execute(
            "UPDATE users SET deleted_at = NOW() WHERE id = ?", [$id]
        );
    }

    public static function findAll(array $filters = [], int $limit = PER_PAGE, int $offset = 0): array {
        $where = ['u.deleted_at IS NULL'];
        $params = [];

        if (!empty($filters['role'])) {
            $where[] = 'u.role = ?';
            $params[] = $filters['role'];
        }
        if (!empty($filters['status'])) {
            $where[] = 'u.status = ?';
            $params[] = $filters['status'];
        }
        if (!empty($filters['search'])) {
            $where[] = '(u.name LIKE ? OR u.email LIKE ?)';
            $params[] = '%' . $filters['search'] . '%';
            $params[] = '%' . $filters['search'] . '%';
        }

        $whereStr = implode(' AND ', $where);
        $params[] = $limit;
        $params[] = $offset;

        return Database::fetchAll(
            "SELECT u.* FROM users u WHERE $whereStr ORDER BY u.created_at DESC LIMIT ? OFFSET ?",
            $params
        );
    }

    public static function count(array $filters = []): int {
        $where = ['deleted_at IS NULL'];
        $params = [];
        if (!empty($filters['role'])) { $where[] = 'role = ?'; $params[] = $filters['role']; }
        if (!empty($filters['status'])) { $where[] = 'status = ?'; $params[] = $filters['status']; }
        if (!empty($filters['search'])) {
            $where[] = '(name LIKE ? OR email LIKE ?)';
            $params[] = '%'.$filters['search'].'%';
            $params[] = '%'.$filters['search'].'%';
        }
        $whereStr = implode(' AND ', $where);
        $row = Database::fetch("SELECT COUNT(*) as cnt FROM users WHERE $whereStr", $params);
        return (int)($row['cnt'] ?? 0);
    }
}
