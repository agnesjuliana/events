<?php
class Tenant {
    public static function findById(string $id): ?array {
        return Database::fetch(
            "SELECT t.*, u.name, u.email, u.status as user_status
             FROM tenants t JOIN users u ON t.user_id = u.id
             WHERE t.id = ? AND t.deleted_at IS NULL", [$id]
        );
    }

    public static function findByUserId(string $userId): ?array {
        return Database::fetch(
            "SELECT * FROM tenants WHERE user_id = ? AND deleted_at IS NULL", [$userId]
        );
    }

    public static function create(array $data): void {
        Database::query(
            "INSERT INTO tenants (id, user_id, organization_name, contact_person, contact_phone, address, registration_status)
             VALUES (:id, :user_id, :organization_name, :contact_person, :contact_phone, :address, :registration_status)",
            $data
        );
    }

    public static function update(string $id, array $data): void {
        $sets = implode(', ', array_map(fn($k) => "`$k` = :$k", array_keys($data)));
        $data['id'] = $id;
        Database::query("UPDATE tenants SET $sets WHERE id = :id", $data);
    }

    public static function approve(string $id, string $approvedBy): void {
        Database::execute(
            "UPDATE tenants SET registration_status = 'APPROVED', approved_by = ?, approved_at = NOW(), rejection_reason = NULL WHERE id = ?",
            [$approvedBy, $id]
        );
    }

    public static function reject(string $id, string $approvedBy, string $reason): void {
        Database::execute(
            "UPDATE tenants SET registration_status = 'REJECTED', approved_by = ?, approved_at = NOW(), rejection_reason = ? WHERE id = ?",
            [$approvedBy, $reason, $id]
        );
    }

    public static function softDelete(string $id): void {
        Database::execute("UPDATE tenants SET deleted_at = NOW() WHERE id = ?", [$id]);
    }

    public static function findAll(array $filters = [], int $limit = PER_PAGE, int $offset = 0): array {
        $where = ['t.deleted_at IS NULL'];
        $params = [];

        if (!empty($filters['status'])) {
            $where[] = 't.registration_status = ?';
            $params[] = $filters['status'];
        }
        if (!empty($filters['search'])) {
            $where[] = '(t.organization_name LIKE ? OR u.name LIKE ? OR u.email LIKE ?)';
            $params[] = '%'.$filters['search'].'%';
            $params[] = '%'.$filters['search'].'%';
            $params[] = '%'.$filters['search'].'%';
        }

        $whereStr = implode(' AND ', $where);
        $params[] = $limit;
        $params[] = $offset;

        return Database::fetchAll(
            "SELECT t.*, u.name, u.email, u.status as user_status
             FROM tenants t JOIN users u ON t.user_id = u.id
             WHERE $whereStr ORDER BY t.created_at DESC LIMIT ? OFFSET ?",
            $params
        );
    }

    public static function count(array $filters = []): int {
        $where = ['t.deleted_at IS NULL'];
        $params = [];
        if (!empty($filters['status'])) { $where[] = 't.registration_status = ?'; $params[] = $filters['status']; }
        if (!empty($filters['search'])) {
            $where[] = '(t.organization_name LIKE ? OR u.name LIKE ?)';
            $params[] = '%'.$filters['search'].'%';
            $params[] = '%'.$filters['search'].'%';
        }
        $whereStr = implode(' AND ', $where);
        $row = Database::fetch(
            "SELECT COUNT(*) as cnt FROM tenants t JOIN users u ON t.user_id = u.id WHERE $whereStr", $params
        );
        return (int)($row['cnt'] ?? 0);
    }
}
