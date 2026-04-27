<?php
class RegistrationSlot {
    public static function findById(string $id): ?array {
        return Database::fetch("SELECT rs.*,es.slot_number,es.price,es.slot_width,es.slot_long,es.slot_label,e.name as event_name FROM registration_slots rs LEFT JOIN event_slots es ON rs.slot_id=es.id LEFT JOIN events e ON es.event_id=e.id WHERE rs.id=? AND rs.deleted_at IS NULL",[$id]);
    }
    public static function create(array $data): string {
        $data['id']??=uuid4();
        $f=implode(',',array_map(fn($k)=>"`$k`",array_keys($data)));
        $p=implode(',',array_map(fn($k)=>":$k",array_keys($data)));
        Database::query("INSERT INTO registration_slots ($f) VALUES ($p)",$data);
        return $data['id'];
    }
    public static function cancel(string $id): void {
        Database::execute("UPDATE registration_slots SET status='CANCELLED' WHERE id=?",[$id]);
    }
    public static function softDelete(string $id): void {
        Database::execute("UPDATE registration_slots SET deleted_at=NOW() WHERE id=?",[$id]);
    }
    public static function findByRegistration(string $erId): array {
        return Database::fetchAll("SELECT rs.*,es.slot_number,es.slot_label,es.price,es.slot_width,es.slot_long FROM registration_slots rs LEFT JOIN event_slots es ON rs.slot_id=es.id WHERE rs.event_registration_id=? AND rs.deleted_at IS NULL",[$erId]);
    }
    public static function findByTenant(string $tenantId): array {
        return Database::fetchAll("SELECT rs.*,es.slot_number,es.slot_label,es.price,e.name as event_name,e.event_start,e.event_end FROM registration_slots rs JOIN event_registrations er ON rs.event_registration_id=er.id JOIN event_slots es ON rs.slot_id=es.id JOIN events e ON es.event_id=e.id WHERE er.tenant_id=? AND rs.deleted_at IS NULL ORDER BY e.event_start DESC",[$tenantId]);
    }
}
