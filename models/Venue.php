<?php
class Venue {
    public static function findById(string $id): ?array {
        return Database::fetch("SELECT * FROM venues WHERE id = ? AND deleted_at IS NULL", [$id]);
    }

    public static function create(array $data): string {
        $data['id'] ??= uuid4();
        $fields = implode(', ', array_map(fn($k) => "`$k`", array_keys($data)));
        $ph     = implode(', ', array_map(fn($k) => ":$k", array_keys($data)));
        Database::query("INSERT INTO venues ($fields) VALUES ($ph)", $data);
        return $data['id'];
    }

    public static function update(string $id, array $data): void {
        $sets = implode(', ', array_map(fn($k) => "`$k` = :$k", array_keys($data)));
        $data['id'] = $id;
        Database::query("UPDATE venues SET $sets WHERE id = :id", $data);
    }

    public static function softDelete(string $id): void {
        Database::execute("UPDATE venues SET deleted_at = NOW() WHERE id = ?", [$id]);
    }

    public static function findAll(array $filters = [], int $limit = PER_PAGE, int $offset = 0): array {
        $where = ['deleted_at IS NULL'];
        $params = [];
        if (!empty($filters['status'])) { $where[] = 'status = ?'; $params[] = $filters['status']; }
        if (!empty($filters['search'])) {
            $where[] = '(name LIKE ? OR address LIKE ?)';
            $params[] = '%'.$filters['search'].'%';
            $params[] = '%'.$filters['search'].'%';
        }
        $whereStr = implode(' AND ', $where);
        $params[] = $limit; $params[] = $offset;
        return Database::fetchAll("SELECT * FROM venues WHERE $whereStr ORDER BY name ASC LIMIT ? OFFSET ?", $params);
    }

    public static function count(array $filters = []): int {
        $where = ['deleted_at IS NULL']; $params = [];
        if (!empty($filters['search'])) { $where[] = 'name LIKE ?'; $params[] = '%'.$filters['search'].'%'; }
        $row = Database::fetch("SELECT COUNT(*) as cnt FROM venues WHERE ".implode(' AND ',$where), $params);
        return (int)($row['cnt'] ?? 0);
    }

    public static function findActive(): array {
        return Database::fetchAll("SELECT * FROM venues WHERE status = 'ACTIVE' AND deleted_at IS NULL ORDER BY name");
    }
}
