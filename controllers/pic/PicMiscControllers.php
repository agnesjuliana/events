<?php
require_once ROOT_PATH.'/models/RegistrationAttendance.php';
require_once ROOT_PATH.'/models/EventRegistration.php';
require_once ROOT_PATH.'/models/EventOrganizer.php';
require_once ROOT_PATH.'/models/Event.php';
require_once ROOT_PATH.'/models/RegistrationSlot.php';
require_once ROOT_PATH.'/models/EventSlot.php';
require_once ROOT_PATH.'/models/Notification.php';

class PicSlotAssignmentsController {
    private function getOrg(): array {
        $org=EventOrganizer::findByUserId(Auth::user()['id']); if(!$org) Response::abort(403); return $org;
    }
    public function index(): void {
        Auth::requireRole(ROLE_PIC);
        $org=$this->getOrg(); $eventId=$_GET['event_id']??'';
        $filters=array_filter(['organizer_id'=>$org['id'],'status'=>'APPROVED','event_id'=>$eventId]);
        $registrations=EventRegistration::findAll($filters,50,0);
        $myEvents=Database::fetchAll("SELECT id,name FROM events WHERE organizer_id=? AND status='APPROVED' AND deleted_at IS NULL",[$org['id']]);
        $flash=getFlash(); $pageTitle='Penugasan Slot'; $currentPage='slot-assignments';
        require ROOT_PATH.'/views/pic/slot_assignments/index.php';
    }
    public function show(string $regId): void {
        Auth::requireRole(ROLE_PIC);
        $org=$this->getOrg();
        $reg=EventRegistration::findById($regId); if(!$reg) Response::abort(404);
        $event=Event::findById($reg['event_id']); if(!$event||$event['organizer_id']!==$org['id']) Response::abort(403);
        $assignedSlots=RegistrationSlot::findByRegistration($regId);
        $availableSlots=EventSlot::findAvailableByEvent($reg['event_id']);
        $pageTitle='Penugasan Slot'; $currentPage='slot-assignments';
        require ROOT_PATH.'/views/pic/slot_assignments/show.php';
    }
    public function assign(): void {
        Auth::requireRole(ROLE_PIC); verifyCsrf();
        $org=$this->getOrg();
        $regId=$_POST['registration_id']??''; $slotId=$_POST['slot_id']??'';
        if(!$regId||!$slotId){ flash('error','Data tidak lengkap.'); Response::back(); }
        $reg=EventRegistration::findById($regId); if(!$reg) Response::abort(404);
        $event=Event::findById($reg['event_id']); if(!$event||$event['organizer_id']!==$org['id']) Response::abort(403);
        $slot=EventSlot::findById($slotId); if(!$slot||$slot['is_booked']){ flash('error','Slot tidak tersedia.'); Response::redirect('/pic/slot-assignments/'.$regId); }
        Database::beginTransaction();
        try{
            RegistrationSlot::create(['event_registration_id'=>$regId,'slot_id'=>$slotId,'status'=>SLOT_CONFIRMED,'assigned_by'=>Auth::user()['id']]);
            EventSlot::markBooked($slotId,true);
            $tUser=Database::fetch("SELECT u.id FROM tenants t JOIN users u ON t.user_id=u.id WHERE t.id=?",[$reg['tenant_id']]);
            if($tUser) Notification::create($tUser['id'],"Slot Ditetapkan","Anda ditetapkan ke slot #{$slot['slot_number']} untuk event '{$reg['event_name']}'.",'SUCCESS','slot_assignments',$regId);
            Database::commit();
            flash('success',"Slot #{$slot['slot_number']} berhasil ditetapkan.");
        }catch(Exception $e){ Database::rollback(); flash('error','Gagal: '.$e->getMessage()); }
        Response::redirect('/pic/slot-assignments/'.$regId);
    }
    public function cancel(string $id): void {
        Auth::requireRole(ROLE_PIC); verifyCsrf();
        $rs=RegistrationSlot::findById($id); if(!$rs) Response::abort(404);
        RegistrationSlot::cancel($id); EventSlot::markBooked($rs['slot_id'],false);
        flash('success','Penugasan slot dibatalkan.');
        Response::redirect('/pic/slot-assignments/'.$rs['event_registration_id']);
    }
}

class PicAttendanceController {
    private function getOrg(): array {
        $org=EventOrganizer::findByUserId(Auth::user()['id']); if(!$org) Response::abort(403); return $org;
    }
    public function index(): void {
        Auth::requireRole(ROLE_PIC);
        $org=$this->getOrg();
        $events=Database::fetchAll("SELECT id,name,event_start FROM events WHERE organizer_id=? AND status IN ('APPROVED','ONGOING','COMPLETED') AND deleted_at IS NULL ORDER BY event_start DESC",[$org['id']]);
        $pageTitle='Absensi'; $currentPage='attendance';
        require ROOT_PATH.'/views/pic/attendance/index.php';
    }
    public function byEvent(string $eventId): void {
        Auth::requireRole(ROLE_PIC);
        $org=$this->getOrg();
        $event=Event::findById($eventId); if(!$event||$event['organizer_id']!==$org['id']) Response::abort(403);
        $attendances=RegistrationAttendance::findByEvent($eventId);
        $approvedRegs=Database::fetchAll("SELECT er.*,t.organization_name,u.name as tenant_user_name FROM event_registrations er JOIN tenants t ON er.tenant_id=t.id JOIN users u ON t.user_id=u.id LEFT JOIN registration_attendances ra ON ra.event_registration_id=er.id WHERE er.event_id=? AND er.registration_status='APPROVED' AND er.deleted_at IS NULL ORDER BY t.organization_name",[$eventId]);
        $rate=RegistrationAttendance::attendanceRateByEvent($eventId);
        $flash=getFlash(); $pageTitle="Absensi — {$event['name']}"; $currentPage='attendance';
        require ROOT_PATH.'/views/pic/attendance/event.php';
    }
    public function checkin(string $regId): void {
        Auth::requireRole(ROLE_PIC); verifyCsrf();
        $org=$this->getOrg();
        $reg=EventRegistration::findById($regId); if(!$reg) Response::abort(404);
        $event=Event::findById($reg['event_id']); if(!$event||$event['organizer_id']!==$org['id']) Response::abort(403);
        $status=$_POST['status']??'PRESENT'; $notes=$_POST['notes']??null;
        RegistrationAttendance::checkin($regId,Auth::user()['id'],$status,$notes);
        flash('success','Absensi dicatat.');
        Response::redirect('/pic/attendance/'.$reg['event_id']);
    }
}

class PicReportsController {
    private function getOrg(): array {
        $org=EventOrganizer::findByUserId(Auth::user()['id']); if(!$org) Response::abort(403); return $org;
    }
    public function index(): void {
        Auth::requireRole(ROLE_PIC);
        $org=$this->getOrg();
        $stats=['total_events'=>(int)(Database::fetch("SELECT COUNT(*) as c FROM events WHERE organizer_id=? AND deleted_at IS NULL",[$org['id']])['c']??0),'total_regs'=>(int)(Database::fetch("SELECT COUNT(*) as c FROM event_registrations er JOIN events e ON er.event_id=e.id WHERE e.organizer_id=? AND er.deleted_at IS NULL",[$org['id']])['c']??0),'approved_regs'=>(int)(Database::fetch("SELECT COUNT(*) as c FROM event_registrations er JOIN events e ON er.event_id=e.id WHERE e.organizer_id=? AND er.registration_status='APPROVED' AND er.deleted_at IS NULL",[$org['id']])['c']??0)];
        $topEvents=Database::fetchAll("SELECT e.name,COUNT(er.id) as reg_count FROM events e LEFT JOIN event_registrations er ON er.event_id=e.id AND er.deleted_at IS NULL WHERE e.organizer_id=? AND e.deleted_at IS NULL GROUP BY e.id ORDER BY reg_count DESC LIMIT 5",[$org['id']]);
        $pageTitle='Laporan'; $currentPage='reports';
        require ROOT_PATH.'/views/pic/reports/index.php';
    }
    public function export(): void {
        Auth::requireRole(ROLE_PIC);
        $org=$this->getOrg();
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="laporan_pic_'.date('Y-m-d').'.csv"');
        $out=fopen('php://output','w');
        fprintf($out,chr(0xEF).chr(0xBB).chr(0xBF));
        fputcsv($out,['Event','Tenant','Status Pendaftaran','Slot','Absensi']);
        $rows=Database::fetchAll("SELECT e.name as event_name,t.organization_name,er.registration_status,es.slot_number,ra.attendance_status FROM event_registrations er JOIN events e ON er.event_id=e.id JOIN tenants t ON er.tenant_id=t.id LEFT JOIN registration_slots rs ON rs.event_registration_id=er.id LEFT JOIN event_slots es ON rs.slot_id=es.id LEFT JOIN registration_attendances ra ON ra.event_registration_id=er.id WHERE e.organizer_id=? AND er.deleted_at IS NULL ORDER BY e.event_start DESC",[$org['id']]);
        foreach($rows as $r) fputcsv($out,[$r['event_name'],$r['organization_name'],$r['registration_status'],$r['slot_number']??'-',$r['attendance_status']??'-']);
        fclose($out); exit;
    }
}

class PicNotificationsController {
    public function index(): void {
        Auth::requireRole(ROLE_PIC);
        require_once ROOT_PATH.'/models/Notification.php';
        $notifs=Notification::findByUser(Auth::user()['id'],50);
        $pageTitle='Notifikasi'; $currentPage='notifications';
        require ROOT_PATH.'/views/shared/notifications.php';
    }
    public function markRead(string $id): void { Auth::requireRole(ROLE_PIC); verifyCsrf(); require_once ROOT_PATH.'/models/Notification.php'; Notification::markRead($id); Response::json(['success'=>true]); }
    public function markAllRead(): void { Auth::requireRole(ROLE_PIC); verifyCsrf(); require_once ROOT_PATH.'/models/Notification.php'; Notification::markAllRead(Auth::user()['id']); flash('success','Semua notifikasi ditandai dibaca.'); Response::redirect('/pic/notifications'); }
}
