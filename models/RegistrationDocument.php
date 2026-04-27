<?php
class RegistrationDocument {
    public static function findById(string $id): ?array {
        return Database::fetch("SELECT * FROM registration_documents WHERE id=? AND deleted_at IS NULL",[$id]);
    }
    public static function create(array $data): string {
        $data['id']??=uuid4();
        $f=implode(',',array_map(fn($k)=>"`$k`",array_keys($data)));
        $p=implode(',',array_map(fn($k)=>":$k",array_keys($data)));
        Database::query("INSERT INTO registration_documents ($f) VALUES ($p)",$data);
        return $data['id'];
    }
    public static function verify(string $id, string $by): void {
        Database::execute("UPDATE registration_documents SET verified_status='VERIFIED',verified_by=?,verified_at=NOW(),rejection_note=NULL WHERE id=?",[$by,$id]);
    }
    public static function reject(string $id, string $by, string $note): void {
        Database::execute("UPDATE registration_documents SET verified_status='REJECTED',verified_by=?,verified_at=NOW(),rejection_note=? WHERE id=?",[$by,$note,$id]);
    }
    public static function softDelete(string $id): void {
        Database::execute("UPDATE registration_documents SET deleted_at=NOW() WHERE id=?",[$id]);
    }
    /** Documents for a specific event registration */
    public static function findByRegistration(string $erId): array {
        return Database::fetchAll("SELECT * FROM registration_documents WHERE event_registration_id=? AND deleted_at IS NULL ORDER BY created_at DESC",[$erId]);
    }
    /** Profile-level documents for a tenant (no registration link) */
    public static function findByTenant(string $tenantId): array {
        return Database::fetchAll("SELECT * FROM registration_documents WHERE tenant_id=? AND (event_registration_id IS NULL) AND deleted_at IS NULL ORDER BY created_at DESC",[$tenantId]);
    }
    /** All documents for a tenant (profile + registrations) */
    public static function findAllForTenant(string $tenantId): array {
        return Database::fetchAll("SELECT rd.*,er.event_id,e.name as event_name FROM registration_documents rd LEFT JOIN event_registrations er ON rd.event_registration_id=er.id LEFT JOIN events e ON er.event_id=e.id WHERE rd.tenant_id=? AND rd.deleted_at IS NULL ORDER BY rd.created_at DESC",[$tenantId]);
    }
    public static function findAll(array $f=[], int $limit=PER_PAGE, int $offset=0): array {
        $w=['rd.deleted_at IS NULL']; $p=[];
        if(!empty($f['status'])){ $w[]='rd.verified_status=?'; $p[]=$f['status']; }
        if(!empty($f['type'])){ $w[]='rd.document_type=?'; $p[]=$f['type']; }
        $p[]=$limit; $p[]=$offset;
        return Database::fetchAll("SELECT rd.*,t.organization_name,e.name as event_name FROM registration_documents rd LEFT JOIN tenants t ON rd.tenant_id=t.id LEFT JOIN event_registrations er ON rd.event_registration_id=er.id LEFT JOIN events e ON er.event_id=e.id WHERE ".implode(' AND ',$w)." ORDER BY rd.created_at DESC LIMIT ? OFFSET ?",$p);
    }
    public static function count(array $f=[]): int {
        $w=['deleted_at IS NULL']; $p=[];
        if(!empty($f['status'])){ $w[]='verified_status=?'; $p[]=$f['status']; }
        $row=Database::fetch("SELECT COUNT(*) as cnt FROM registration_documents WHERE ".implode(' AND ',$w),$p);
        return (int)($row['cnt']??0);
    }
}
