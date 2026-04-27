<?php
require_once ROOT_PATH.'/models/RegistrationAttendance.php';
require_once ROOT_PATH.'/models/EventRegistration.php';

class AdminAttendanceController {
    public function index(): void {
        Auth::requireRole(ROLE_ADMIN);
        $events=Database::fetchAll("SELECT id,name,event_start FROM events WHERE status IN ('APPROVED','ONGOING','COMPLETED') AND deleted_at IS NULL ORDER BY event_start DESC");
        $pageTitle='Absensi'; $currentPage='attendance';
        require ROOT_PATH.'/views/admin/attendance/index.php';
    }
    public function byEvent(string $eventId): void {
        Auth::requireRole(ROLE_ADMIN);
        $event=Event::findById($eventId); if(!$event) Response::abort(404);
        $attendances=RegistrationAttendance::findByEvent($eventId);
        // Get registrations without attendance record
        $approvedRegs=Database::fetchAll("SELECT er.*,t.organization_name,u.name as tenant_user_name FROM event_registrations er JOIN tenants t ON er.tenant_id=t.id JOIN users u ON t.user_id=u.id LEFT JOIN registration_attendances ra ON ra.event_registration_id=er.id WHERE er.event_id=? AND er.registration_status='APPROVED' AND er.deleted_at IS NULL ORDER BY t.organization_name",[$eventId]);
        $rate=RegistrationAttendance::attendanceRateByEvent($eventId);
        $flash=getFlash(); $pageTitle="Absensi — {$event['name']}"; $currentPage='attendance';
        require ROOT_PATH.'/views/admin/attendance/event.php';
    }
    public function checkin(string $regId): void {
        Auth::requireRole(ROLE_ADMIN); verifyCsrf();
        $reg=EventRegistration::findById($regId); if(!$reg) Response::abort(404);
        $status=$_POST['status']??'PRESENT'; $notes=$_POST['notes']??null;
        RegistrationAttendance::checkin($regId,Auth::user()['id'],$status,$notes);
        logActivity(Auth::user()['id'],'CHECKIN','attendance',$regId,"Check-in: {$reg['organization_name']} status=$status");
        flash('success','Absensi berhasil dicatat.');
        Response::redirect('/admin/attendance/'.$reg['event_id']);
    }
}
