<?php
class EventRegistration {
    public static function findById(string $id): ?array {
        return Database::fetch(
            "SELECT er.*,e.name as event_name,e.event_start,e.event_end,
                    t.organization_name,u.name as tenant_user_name,u.email as tenant_email,
                    ab.name as approved_by_name
             FROM event_registrations er
             LEFT JOIN events e ON er.event_id=e.id
             LEFT JOIN tenants t ON er.tenant_id=t.id
             LEFT JOIN users u ON t.user_id=u.id
             LEFT JOIN users ab ON er.approved_by=ab.id
             WHERE er.id=? AND er.deleted_at IS NULL",[$id]
        );
    }
    public static function create(array $data): string {
        $data['id']??=uuid4();
        $f=implode(',',array_map(fn($k)=>"`$k`",array_keys($data)));
        $p=implode(',',array_map(fn($k)=>":$k",array_keys($data)));
        Database::query("INSERT INTO event_registrations ($f) VALUES ($p)",$data);
        return $data['id'];
    }
    public static function approve(string $id, string $by): void {
        Database::execute("UPDATE event_registrations SET registration_status='APPROVED',approved_by=?,approved_at=NOW() WHERE id=?",[$by,$id]);
    }
    public static function reject(string $id, string $by, string $reason): void {
        Database::execute("UPDATE event_registrations SET registration_status='REJECTED',approved_by=?,approved_at=NOW(),rejection_reason=? WHERE id=?",[$by,$reason,$id]);
    }
    public static function cancel(string $id): void {
        Database::execute("UPDATE event_registrations SET registration_status='CANCELLED' WHERE id=?",[$id]);
    }
    public static function findAll(array $f=[], int $limit=PER_PAGE, int $offset=0): array {
        $w=['er.deleted_at IS NULL']; $p=[];
        if(!empty($f['status'])){ $w[]='er.registration_status=?'; $p[]=$f['status']; }
        if(!empty($f['event_id'])){ $w[]='er.event_id=?'; $p[]=$f['event_id']; }
        if(!empty($f['tenant_id'])){ $w[]='er.tenant_id=?'; $p[]=$f['tenant_id']; }
        if(!empty($f['organizer_id'])){ $w[]='e.organizer_id=?'; $p[]=$f['organizer_id']; }
        if(!empty($f['search'])){ $w[]='(e.name LIKE ? OR t.organization_name LIKE ? OR u.name LIKE ?)'; $p[]='%'.$f['search'].'%'; $p[]='%'.$f['search'].'%'; $p[]='%'.$f['search'].'%'; }
        $p[]=$limit; $p[]=$offset;
        return Database::fetchAll(
            "SELECT er.*,e.name as event_name,e.event_start,t.organization_name,u.name as tenant_user_name
             FROM event_registrations er
             LEFT JOIN events e ON er.event_id=e.id
             LEFT JOIN tenants t ON er.tenant_id=t.id
             LEFT JOIN users u ON t.user_id=u.id
             WHERE ".implode(' AND ',$w)." ORDER BY er.registered_at DESC LIMIT ? OFFSET ?", $p);
    }
    public static function count(array $f=[]): int {
        $w=['er.deleted_at IS NULL']; $p=[];
        if(!empty($f['status'])){ $w[]='er.registration_status=?'; $p[]=$f['status']; }
        if(!empty($f['event_id'])){ $w[]='er.event_id=?'; $p[]=$f['event_id']; }
        if(!empty($f['tenant_id'])){ $w[]='er.tenant_id=?'; $p[]=$f['tenant_id']; }
        if(!empty($f['organizer_id'])){ $w[]='e.organizer_id=?'; $p[]=$f['organizer_id']; }
        $row=Database::fetch("SELECT COUNT(*) as cnt FROM event_registrations er LEFT JOIN events e ON er.event_id=e.id WHERE ".implode(' AND ',$w),$p);
        return (int)($row['cnt']??0);
    }
    public static function existsForTenantEvent(string $tenantId, string $eventId): bool {
        $row=Database::fetch("SELECT id FROM event_registrations WHERE tenant_id=? AND event_id=? AND registration_status != 'CANCELLED' AND deleted_at IS NULL",[$tenantId,$eventId]);
        return (bool)$row;
    }
}
