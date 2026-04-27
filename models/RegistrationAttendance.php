<?php
class RegistrationAttendance {
    public static function findByRegistration(string $erId): ?array {
        return Database::fetch("SELECT ra.*,u.name as checked_in_by_name FROM registration_attendances ra LEFT JOIN users u ON ra.checked_in_by=u.id WHERE ra.event_registration_id=?",[$erId]);
    }
    public static function checkin(string $erId, string $by, string $status='PRESENT', ?string $notes=null): void {
        $existing=self::findByRegistration($erId);
        if($existing){
            Database::execute("UPDATE registration_attendances SET attendance_status=?,checked_in_at=NOW(),checked_in_by=?,notes=? WHERE event_registration_id=?",[$status,$by,$notes,$erId]);
        } else {
            Database::query("INSERT INTO registration_attendances (id,event_registration_id,attendance_status,checked_in_at,checked_in_by,notes) VALUES (?,?,?,NOW(),?,?)",[uuid4(),$erId,$status,$by,$notes]);
        }
    }
    public static function findByEvent(string $eventId): array {
        return Database::fetchAll(
            "SELECT ra.*,er.tenant_id,t.organization_name,u.name as tenant_user_name,es.slot_number
             FROM registration_attendances ra
             JOIN event_registrations er ON ra.event_registration_id=er.id
             JOIN tenants t ON er.tenant_id=t.id
             JOIN users u ON t.user_id=u.id
             LEFT JOIN registration_slots rs ON rs.event_registration_id=er.id
             LEFT JOIN event_slots es ON rs.slot_id=es.id
             WHERE er.event_id=? ORDER BY ra.checked_in_at DESC",[$eventId]
        );
    }
    public static function findByTenant(string $tenantId): array {
        return Database::fetchAll(
            "SELECT ra.*,e.name as event_name,e.event_start FROM registration_attendances ra JOIN event_registrations er ON ra.event_registration_id=er.id JOIN events e ON er.event_id=e.id WHERE er.tenant_id=? ORDER BY e.event_start DESC",[$tenantId]
        );
    }
    public static function attendanceRateByEvent(string $eventId): float {
        $row=Database::fetch("SELECT COUNT(*) as total,SUM(CASE WHEN ra.attendance_status IN ('PRESENT','LATE') THEN 1 ELSE 0 END) as present FROM registration_attendances ra JOIN event_registrations er ON ra.event_registration_id=er.id WHERE er.event_id=?",[$eventId]);
        if(!$row||!$row['total']) return 0;
        return round($row['present']/$row['total']*100,1);
    }
}
