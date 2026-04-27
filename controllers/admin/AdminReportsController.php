<?php
class AdminReportsController {
    public function index(): void {
        Auth::requireRole(ROLE_ADMIN);
        // Overall stats
        $stats=[
            'total_events'      =>(int)(Database::fetch("SELECT COUNT(*) as c FROM events WHERE deleted_at IS NULL")['c']??0),
            'completed_events'  =>(int)(Database::fetch("SELECT COUNT(*) as c FROM events WHERE status='COMPLETED' AND deleted_at IS NULL")['c']??0),
            'total_tenants'     =>(int)(Database::fetch("SELECT COUNT(*) as c FROM tenants WHERE deleted_at IS NULL")['c']??0),
            'verified_tenants'  =>(int)(Database::fetch("SELECT COUNT(*) as c FROM tenants WHERE registration_status='APPROVED' AND deleted_at IS NULL")['c']??0),
            'total_regs'        =>(int)(Database::fetch("SELECT COUNT(*) as c FROM event_registrations WHERE deleted_at IS NULL")['c']??0),
            'approved_regs'     =>(int)(Database::fetch("SELECT COUNT(*) as c FROM event_registrations WHERE registration_status='APPROVED' AND deleted_at IS NULL")['c']??0),
            'total_slots'       =>(int)(Database::fetch("SELECT COUNT(*) as c FROM event_slots WHERE deleted_at IS NULL")['c']??0),
            'booked_slots'      =>(int)(Database::fetch("SELECT COUNT(*) as c FROM event_slots WHERE is_booked=1 AND deleted_at IS NULL")['c']??0),
            'present'           =>(int)(Database::fetch("SELECT COUNT(*) as c FROM registration_attendances WHERE attendance_status='PRESENT'")['c']??0),
            'total_attendance'  =>(int)(Database::fetch("SELECT COUNT(*) as c FROM registration_attendances")['c']??0),
        ];
        // Events by month (12 months)
        $eventsByMonth=Database::fetchAll("SELECT DATE_FORMAT(created_at,'%Y-%m') as m,COUNT(*) as cnt FROM events WHERE deleted_at IS NULL AND created_at >= DATE_SUB(NOW(),INTERVAL 12 MONTH) GROUP BY m ORDER BY m");
        // Registrations by status
        $regsByStatus=Database::fetchAll("SELECT registration_status,COUNT(*) as cnt FROM event_registrations WHERE deleted_at IS NULL GROUP BY registration_status");
        // Top events by registration count
        $topEvents=Database::fetchAll("SELECT e.name,COUNT(er.id) as reg_count FROM events e LEFT JOIN event_registrations er ON er.event_id=e.id AND er.deleted_at IS NULL WHERE e.deleted_at IS NULL GROUP BY e.id ORDER BY reg_count DESC LIMIT 10");
        $pageTitle='Laporan'; $currentPage='reports';
        require ROOT_PATH.'/views/admin/reports/index.php';
    }
    public function export(): void {
        Auth::requireRole(ROLE_ADMIN);
        $type=$_GET['type']??'events';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="laporan_'.$type.'_'.date('Y-m-d').'.csv"');
        $out=fopen('php://output','w');
        fprintf($out,chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM
        if($type==='events'){
            fputcsv($out,['Nama Event','Organizer','Tgl Mulai','Tgl Selesai','Status','Total Pendaftaran','Total Slot']);
            $rows=Database::fetchAll("SELECT e.name,eo.organization_name,e.event_start,e.event_end,e.status,(SELECT COUNT(*) FROM event_registrations er WHERE er.event_id=e.id AND er.deleted_at IS NULL) as reg_count,(SELECT COUNT(*) FROM event_slots es WHERE es.event_id=e.id AND es.deleted_at IS NULL) as slot_count FROM events e LEFT JOIN event_organizers eo ON e.organizer_id=eo.id WHERE e.deleted_at IS NULL ORDER BY e.event_start DESC");
            foreach($rows as $r) fputcsv($out,[$r['name'],$r['organization_name'],formatDate($r['event_start']),formatDate($r['event_end']),$r['status'],$r['reg_count'],$r['slot_count']]);
        } elseif($type==='tenants'){
            fputcsv($out,['Nama Tenant','Penanggung Jawab','Email','Telepon','Status','Tgl Daftar']);
            $rows=Database::fetchAll("SELECT t.organization_name,u.name,u.email,t.contact_phone,t.registration_status,t.registered_at FROM tenants t JOIN users u ON t.user_id=u.id WHERE t.deleted_at IS NULL ORDER BY t.registered_at DESC");
            foreach($rows as $r) fputcsv($out,[$r['organization_name'],$r['name'],$r['email'],$r['contact_phone'],$r['registration_status'],formatDate($r['registered_at'])]);
        } elseif($type==='attendance'){
            fputcsv($out,['Event','Tenant','Slot','Status Absensi','Check-In']);
            $rows=Database::fetchAll("SELECT e.name as event_name,t.organization_name,es.slot_number,ra.attendance_status,ra.checked_in_at FROM registration_attendances ra JOIN event_registrations er ON ra.event_registration_id=er.id JOIN events e ON er.event_id=e.id JOIN tenants t ON er.tenant_id=t.id LEFT JOIN registration_slots rs ON rs.event_registration_id=er.id LEFT JOIN event_slots es ON rs.slot_id=es.id ORDER BY e.event_start DESC");
            foreach($rows as $r) fputcsv($out,[$r['event_name'],$r['organization_name'],$r['slot_number']??'-',$r['attendance_status'],formatDate($r['checked_in_at'],'d M Y H:i')]);
        }
        fclose($out);
        exit;
    }
}
