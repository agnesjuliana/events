<?php
class Event {
    public static function findById(string $id): ?array {
        return Database::fetch(
            "SELECT e.*, eo.organization_name as organizer_name, v.name as venue_name,
                    u.name as approved_by_name
             FROM events e
             LEFT JOIN event_organizers eo ON e.organizer_id = eo.id
             LEFT JOIN venues v ON e.venue_id = v.id
             LEFT JOIN users u ON e.approved_by = u.id
             WHERE e.id = ? AND e.deleted_at IS NULL",
            [$id]
        );
    }

    public static function create(array $data): string {
        $data['id'] ??= uuid4();
        $fields  = implode(', ', array_map(fn($k) => "`$k`", array_keys($data)));
        $placeholders = implode(', ', array_map(fn($k) => ":$k", array_keys($data)));
        Database::query("INSERT INTO events ($fields) VALUES ($placeholders)", $data);
        return $data['id'];
    }

    public static function update(string $id, array $data): void {
        $sets = implode(', ', array_map(fn($k) => "`$k` = :$k", array_keys($data)));
        $data['id'] = $id;
        Database::query("UPDATE events SET $sets WHERE id = :id", $data);
    }

    public static function softDelete(string $id): void {
        Database::execute("UPDATE events SET deleted_at = NOW() WHERE id = ?", [$id]);
    }

    public static function approve(string $id, string $approvedBy): void {
        Database::execute(
            "UPDATE events SET status = 'APPROVED', approved_by = ?, approved_at = NOW(), rejection_reason = NULL WHERE id = ?",
            [$approvedBy, $id]
        );
    }

    public static function reject(string $id, string $approvedBy, string $reason): void {
        Database::execute(
            "UPDATE events SET status = 'REJECTED', approved_by = ?, approved_at = NOW(), rejection_reason = ? WHERE id = ?",
            [$approvedBy, $reason, $id]
        );
    }

    public static function findAll(array $filters = [], int $limit = PER_PAGE, int $offset = 0): array {
        $where = ['e.deleted_at IS NULL'];
        $params = [];

        if (!empty($filters['status'])) { $where[] = 'e.status = ?'; $params[] = $filters['status']; }
        if (!empty($filters['organizer_id'])) { $where[] = 'e.organizer_id = ?'; $params[] = $filters['organizer_id']; }
        if (!empty($filters['venue_type'])) { $where[] = 'e.venue_type = ?'; $params[] = $filters['venue_type']; }
        if (!empty($filters['search'])) {
            $where[] = '(e.name LIKE ? OR eo.organization_name LIKE ?)';
            $params[] = '%'.$filters['search'].'%';
            $params[] = '%'.$filters['search'].'%';
        }

        $whereStr = implode(' AND ', $where);
        $params[] = $limit;
        $params[] = $offset;

        return Database::fetchAll(
            "SELECT e.*, eo.organization_name as organizer_name, v.name as venue_name
             FROM events e
             LEFT JOIN event_organizers eo ON e.organizer_id = eo.id
             LEFT JOIN venues v ON e.venue_id = v.id
             WHERE $whereStr ORDER BY e.event_start DESC LIMIT ? OFFSET ?",
            $params
        );
    }

    public static function count(array $filters = []): int {
        $where = ['e.deleted_at IS NULL'];
        $params = [];
        if (!empty($filters['status'])) { $where[] = 'e.status = ?'; $params[] = $filters['status']; }
        if (!empty($filters['organizer_id'])) { $where[] = 'e.organizer_id = ?'; $params[] = $filters['organizer_id']; }
        if (!empty($filters['search'])) {
            $where[] = 'e.name LIKE ?'; $params[] = '%'.$filters['search'].'%';
        }
        $whereStr = implode(' AND ', $where);
        $row = Database::fetch(
            "SELECT COUNT(*) as cnt FROM events e LEFT JOIN event_organizers eo ON e.organizer_id = eo.id WHERE $whereStr",
            $params
        );
        return (int)($row['cnt'] ?? 0);
    }

    public static function countSlots(string $eventId): array {
        $row = Database::fetch(
            "SELECT COUNT(*) as total, SUM(is_booked) as booked FROM event_slots WHERE event_id = ? AND deleted_at IS NULL",
            [$eventId]
        );
        return ['total' => (int)($row['total'] ?? 0), 'booked' => (int)($row['booked'] ?? 0)];
    }
}
