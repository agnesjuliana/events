<?php
require_once ROOT_PATH.'/models/EventRegistration.php';
require_once ROOT_PATH.'/models/RegistrationDocument.php';
require_once ROOT_PATH.'/models/Notification.php';

class AdminRegistrationsController {
    public function index(): void {
        Auth::requireRole(ROLE_ADMIN);
        $search=$_GET['search']??''; $status=$_GET['status']??''; $eventId=$_GET['event_id']??''; $page=max(1,(int)($_GET['page']??1));
        $filters=array_filter(['search'=>$search,'status'=>$status,'event_id'=>$eventId]);
        $total=EventRegistration::count($filters); $paging=paginate($total,$page);
        $registrations=EventRegistration::findAll($filters,$paging['per_page'],$paging['offset']);
        // For event filter dropdown
        $events=Database::fetchAll("SELECT id,name FROM events WHERE deleted_at IS NULL ORDER BY name");
        $flash=getFlash(); $pageTitle='Pendaftaran'; $currentPage='registrations';
        require ROOT_PATH.'/views/admin/registrations/index.php';
    }
    public function show(string $id): void {
        Auth::requireRole(ROLE_ADMIN);
        $reg=EventRegistration::findById($id); if(!$reg) Response::abort(404);
        $documents=RegistrationDocument::findByRegistration($id);
        require_once ROOT_PATH.'/models/RegistrationSlot.php';
        $slots=RegistrationSlot::findByRegistration($id);
        require_once ROOT_PATH.'/models/RegistrationAttendance.php';
        $attendance=RegistrationAttendance::findByRegistration($id);
        $pageTitle='Detail Pendaftaran'; $currentPage='registrations';
        require ROOT_PATH.'/views/admin/registrations/show.php';
    }
    public function approve(string $id): void {
        Auth::requireRole(ROLE_ADMIN); verifyCsrf();
        $reg=EventRegistration::findById($id); if(!$reg) Response::abort(404);
        EventRegistration::approve($id,Auth::user()['id']);
        $tenantUser=Database::fetch("SELECT u.id FROM tenants t JOIN users u ON t.user_id=u.id WHERE t.id=?",[$reg['tenant_id']]);
        if($tenantUser) Notification::create($tenantUser['id'],"Pendaftaran Event Disetujui","Pendaftaran Anda untuk event '{$reg['event_name']}' telah disetujui!",'SUCCESS','registrations',$id,BASE_URL.'/tenant/registrations/'.$id);
        logActivity(Auth::user()['id'],'APPROVE_REG','registrations',$id,"Setujui pendaftaran event: {$reg['event_name']}");
        flash('success','Pendaftaran disetujui.');
        Response::redirect('/admin/registrations/'.$id);
    }
    public function reject(string $id): void {
        Auth::requireRole(ROLE_ADMIN); verifyCsrf();
        $reg=EventRegistration::findById($id); if(!$reg) Response::abort(404);
        $reason=trim($_POST['reason']??'');
        if(!$reason){ flash('error','Alasan penolakan wajib diisi.'); Response::redirect('/admin/registrations/'.$id); }
        EventRegistration::reject($id,Auth::user()['id'],$reason);
        $tenantUser=Database::fetch("SELECT u.id FROM tenants t JOIN users u ON t.user_id=u.id WHERE t.id=?",[$reg['tenant_id']]);
        if($tenantUser) Notification::create($tenantUser['id'],"Pendaftaran Event Ditolak","Pendaftaran untuk '{$reg['event_name']}' ditolak. Alasan: $reason",'ERROR','registrations',$id);
        logActivity(Auth::user()['id'],'REJECT_REG','registrations',$id,"Tolak pendaftaran");
        flash('success','Pendaftaran ditolak.');
        Response::redirect('/admin/registrations/'.$id);
    }
}
