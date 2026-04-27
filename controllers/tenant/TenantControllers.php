<?php
require_once ROOT_PATH.'/models/Tenant.php';
require_once ROOT_PATH.'/models/Event.php';
require_once ROOT_PATH.'/models/EventRegistration.php';
require_once ROOT_PATH.'/models/RegistrationDocument.php';
require_once ROOT_PATH.'/models/RegistrationSlot.php';
require_once ROOT_PATH.'/models/RegistrationAttendance.php';
require_once ROOT_PATH.'/models/Notification.php';

class TenantDashboardController {
    public function index(): void {
        Auth::requireRole(ROLE_TENANT);
        $user=Auth::user();
        $tenant=Tenant::findByUserId($user['id']);
        if(!$tenant){ flash('error','Profil tenant tidak ditemukan.'); Response::redirect('/auth/logout'); }
        $stats=[
            'reg_status'     =>$tenant['registration_status'],
            'total_regs'     =>(int)(Database::fetch("SELECT COUNT(*) as c FROM event_registrations WHERE tenant_id=? AND deleted_at IS NULL",[$tenant['id']])['c']??0),
            'approved_regs'  =>(int)(Database::fetch("SELECT COUNT(*) as c FROM event_registrations WHERE tenant_id=? AND registration_status='APPROVED' AND deleted_at IS NULL",[$tenant['id']])['c']??0),
            'pending_regs'   =>(int)(Database::fetch("SELECT COUNT(*) as c FROM event_registrations WHERE tenant_id=? AND registration_status='PENDING' AND deleted_at IS NULL",[$tenant['id']])['c']??0),
            'assigned_slots' =>(int)(Database::fetch("SELECT COUNT(*) as c FROM registration_slots rs JOIN event_registrations er ON rs.event_registration_id=er.id WHERE er.tenant_id=? AND rs.status='CONFIRMED' AND rs.deleted_at IS NULL",[$tenant['id']])['c']??0),
        ];
        $upcomingEvents=Database::fetchAll("SELECT e.*,er.registration_status FROM events e JOIN event_registrations er ON er.event_id=e.id WHERE er.tenant_id=? AND e.event_start > NOW() AND e.deleted_at IS NULL AND er.deleted_at IS NULL ORDER BY e.event_start ASC LIMIT 3",[$tenant['id']]);
        $recentRegistrations=EventRegistration::findAll(['tenant_id'=>$tenant['id']],5,0);
        $openEvents=Database::fetchAll("SELECT e.* FROM events e WHERE e.status='APPROVED' AND e.deleted_at IS NULL AND (e.registration_deadline IS NULL OR e.registration_deadline > NOW()) AND e.id NOT IN (SELECT event_id FROM event_registrations WHERE tenant_id=? AND deleted_at IS NULL) ORDER BY e.event_start ASC LIMIT 3",[$tenant['id']]);
        $notifications=Notification::findByUser($user['id'],5);
        $pageTitle='Dashboard'; $currentPage='dashboard';
        require ROOT_PATH.'/views/tenant/dashboard.php';
    }
}

class TenantProfileController {
    public function index(): void {
        Auth::requireRole(ROLE_TENANT);
        $user=Auth::user(); $tenant=Tenant::findByUserId($user['id']);
        $flash=getFlash(); $pageTitle='Profil Saya'; $currentPage='profile';
        require ROOT_PATH.'/views/tenant/profile.php';
    }
    public function update(): void {
        Auth::requireRole(ROLE_TENANT); verifyCsrf();
        $user=Auth::user(); $tenant=Tenant::findByUserId($user['id']);
        require_once ROOT_PATH.'/models/User.php';
        User::update($user['id'],['name'=>trim($_POST['name']??'')]);
        Tenant::update($tenant['id'],['organization_name'=>trim($_POST['org_name']??''),'contact_person'=>trim($_POST['name']??''),'contact_phone'=>trim($_POST['phone']??''),'address'=>trim($_POST['address']??'')]);
        flash('success','Profil berhasil diperbarui.');
        Response::redirect('/tenant/profile');
    }
}

class TenantDocumentsController {
    public function index(): void {
        Auth::requireRole(ROLE_TENANT);
        $user=Auth::user(); $tenant=Tenant::findByUserId($user['id']);
        $documents=RegistrationDocument::findAllForTenant($tenant['id']);
        $flash=getFlash(); $pageTitle='Dokumen Saya'; $currentPage='documents';
        require ROOT_PATH.'/views/tenant/documents.php';
    }
    public function upload(): void {
        Auth::requireRole(ROLE_TENANT); verifyCsrf();
        $user=Auth::user(); $tenant=Tenant::findByUserId($user['id']);
        if(empty($_FILES['file']['name'])){ flash('error','File wajib dipilih.'); Response::redirect('/tenant/documents'); }
        $docType=$_POST['document_type']??DOC_OTHER;
        try{
            $url=uploadFile($_FILES['file'],'documents');
            RegistrationDocument::create(['tenant_id'=>$tenant['id'],'document_type'=>$docType,'document_name'=>trim($_POST['document_name']??basename($_FILES['file']['name'])),'file_url'=>$url,'file_size'=>$_FILES['file']['size'],'event_registration_id'=>$_POST['registration_id']??null]);
            flash('success','Dokumen berhasil diunggah.');
        }catch(Exception $e){ flash('error',$e->getMessage()); }
        Response::redirect('/tenant/documents');
    }
    public function delete(string $id): void {
        Auth::requireRole(ROLE_TENANT); verifyCsrf();
        $user=Auth::user(); $tenant=Tenant::findByUserId($user['id']);
        $doc=RegistrationDocument::findById($id); if(!$doc||$doc['tenant_id']!==$tenant['id']) Response::abort(403);
        RegistrationDocument::softDelete($id);
        flash('success','Dokumen dihapus.');
        Response::redirect('/tenant/documents');
    }
}

class TenantEventsController {
    public function index(): void {
        Auth::requireRole(ROLE_TENANT);
        $search=$_GET['search']??''; $page=max(1,(int)($_GET['page']??1));
        $filters=['status'=>EVENT_APPROVED,'search'=>$search];
        $total=Event::count($filters); $paging=paginate($total,$page);
        $events=Event::findAll($filters,$paging['per_page'],$paging['offset']);
        $user=Auth::user(); $tenant=Tenant::findByUserId($user['id']);
        $flash=getFlash(); $pageTitle='Event Tersedia'; $currentPage='events';
        require ROOT_PATH.'/views/tenant/events/index.php';
    }
    public function show(string $id): void {
        Auth::requireRole(ROLE_TENANT);
        $event=Event::findById($id); if(!$event||$event['status']!==EVENT_APPROVED) Response::abort(404);
        $user=Auth::user(); $tenant=Tenant::findByUserId($user['id']);
        $slotCounts=Event::countSlots($id);
        $alreadyRegistered=$tenant ? EventRegistration::existsForTenantEvent($tenant['id'],$id) : false;
        $pageTitle=$event['name']; $currentPage='events';
        require ROOT_PATH.'/views/tenant/events/show.php';
    }
}

class TenantRegistrationsController {
    public function index(): void {
        Auth::requireRole(ROLE_TENANT);
        $user=Auth::user(); $tenant=Tenant::findByUserId($user['id']);
        $status=$_GET['status']??''; $page=max(1,(int)($_GET['page']??1));
        $filters=array_filter(['tenant_id'=>$tenant['id'],'status'=>$status]);
        $total=EventRegistration::count($filters); $paging=paginate($total,$page);
        $registrations=EventRegistration::findAll($filters,$paging['per_page'],$paging['offset']);
        $flash=getFlash(); $pageTitle='Pendaftaran Saya'; $currentPage='registrations';
        require ROOT_PATH.'/views/tenant/registrations/index.php';
    }
    public function create(string $eventId): void {
        Auth::requireRole(ROLE_TENANT);
        $event=Event::findById($eventId); if(!$event||$event['status']!==EVENT_APPROVED) Response::abort(404);
        $user=Auth::user(); $tenant=Tenant::findByUserId($user['id']);
        if(!$tenant||$tenant['registration_status']!==TENANT_APPROVED){ flash('error','Akun tenant Anda belum diverifikasi.'); Response::redirect('/tenant/events'); }
        if(EventRegistration::existsForTenantEvent($tenant['id'],$eventId)){ flash('error','Anda sudah mendaftar untuk event ini.'); Response::redirect('/tenant/events/'.$eventId); }
        $myDocs=RegistrationDocument::findAllForTenant($tenant['id']);
        $flash=getFlash(); $pageTitle="Daftar: {$event['name']}"; $currentPage='registrations';
        require ROOT_PATH.'/views/tenant/registrations/create.php';
    }
    public function store(): void {
        Auth::requireRole(ROLE_TENANT); verifyCsrf();
        $user=Auth::user(); $tenant=Tenant::findByUserId($user['id']);
        if(!$tenant||$tenant['registration_status']!==TENANT_APPROVED){ flash('error','Akun belum diverifikasi.'); Response::redirect('/tenant/events'); }
        $eventId=trim($_POST['event_id']??'');
        $event=Event::findById($eventId); if(!$event||$event['status']!==EVENT_APPROVED){ flash('error','Event tidak valid.'); Response::redirect('/tenant/events'); }
        if(EventRegistration::existsForTenantEvent($tenant['id'],$eventId)){ flash('error','Anda sudah mendaftar.'); Response::redirect('/tenant/events/'.$eventId); }
        Database::beginTransaction();
        try{
            $regId=EventRegistration::create(['event_id'=>$eventId,'tenant_id'=>$tenant['id'],'registration_status'=>REG_PENDING,'notes'=>trim($_POST['notes']??'')]);
            // Attach selected existing docs
            if(!empty($_POST['existing_docs']) && is_array($_POST['existing_docs'])){
                foreach($_POST['existing_docs'] as $docId){
                    $doc=RegistrationDocument::findById($docId); if($doc&&$doc['tenant_id']===$tenant['id']){
                        Database::execute("UPDATE registration_documents SET event_registration_id=? WHERE id=? AND event_registration_id IS NULL",[$regId,$docId]);
                    }
                }
            }
            // Upload new documents
            if(!empty($_FILES['new_docs']['name'][0])){
                foreach($_FILES['new_docs']['name'] as $i=>$fname){
                    if(!$fname) continue;
                    $file=['name'=>$fname,'type'=>$_FILES['new_docs']['type'][$i],'tmp_name'=>$_FILES['new_docs']['tmp_name'][$i],'error'=>$_FILES['new_docs']['error'][$i],'size'=>$_FILES['new_docs']['size'][$i]];
                    $url=uploadFile($file,'documents');
                    RegistrationDocument::create(['tenant_id'=>$tenant['id'],'event_registration_id'=>$regId,'document_type'=>$_POST['doc_types'][$i]??DOC_OTHER,'document_name'=>$fname,'file_url'=>$url,'file_size'=>$file['size']]);
                }
            }
            Database::commit();
            logActivity($user['id'],'REGISTER_EVENT','registrations',$regId,"Daftar event: {$event['name']}");
            flash('success',"Pendaftaran untuk '{$event['name']}' berhasil dikirim! Menunggu persetujuan.");
        }catch(Exception $e){ Database::rollback(); flash('error','Gagal: '.$e->getMessage()); }
        Response::redirect('/tenant/registrations');
    }
    public function show(string $id): void {
        Auth::requireRole(ROLE_TENANT);
        $user=Auth::user(); $tenant=Tenant::findByUserId($user['id']);
        $reg=EventRegistration::findById($id); if(!$reg||$reg['tenant_id']!==$tenant['id']) Response::abort(403);
        $documents=RegistrationDocument::findByRegistration($id);
        $slots=RegistrationSlot::findByRegistration($id);
        $attendance=RegistrationAttendance::findByRegistration($id);
        $pageTitle='Detail Pendaftaran'; $currentPage='registrations';
        require ROOT_PATH.'/views/tenant/registrations/show.php';
    }
    public function cancel(string $id): void {
        Auth::requireRole(ROLE_TENANT); verifyCsrf();
        $user=Auth::user(); $tenant=Tenant::findByUserId($user['id']);
        $reg=EventRegistration::findById($id); if(!$reg||$reg['tenant_id']!==$tenant['id']) Response::abort(403);
        if(!in_array($reg['registration_status'],[REG_PENDING])){ flash('error','Pendaftaran tidak dapat dibatalkan.'); Response::redirect('/tenant/registrations/'.$id); }
        EventRegistration::cancel($id);
        flash('success','Pendaftaran dibatalkan.');
        Response::redirect('/tenant/registrations');
    }
}

class TenantSlotsController {
    public function index(): void {
        Auth::requireRole(ROLE_TENANT);
        $user=Auth::user(); $tenant=Tenant::findByUserId($user['id']);
        $slots=RegistrationSlot::findByTenant($tenant['id']);
        $pageTitle='Slot Saya'; $currentPage='slots';
        require ROOT_PATH.'/views/tenant/slots.php';
    }
    public function show(string $id): void {
        Auth::requireRole(ROLE_TENANT);
        $user=Auth::user(); $tenant=Tenant::findByUserId($user['id']);
        $slot=RegistrationSlot::findById($id); if(!$slot) Response::abort(404);
        $reg=EventRegistration::findById($slot['event_registration_id']); if(!$reg||$reg['tenant_id']!==$tenant['id']) Response::abort(403);
        $pageTitle='Detail Slot'; $currentPage='slots';
        require ROOT_PATH.'/views/tenant/slot_detail.php';
    }
}

class TenantAttendanceController {
    public function index(): void {
        Auth::requireRole(ROLE_TENANT);
        $user=Auth::user(); $tenant=Tenant::findByUserId($user['id']);
        $attendances=RegistrationAttendance::findByTenant($tenant['id']);
        $pageTitle='Absensi Saya'; $currentPage='attendance';
        require ROOT_PATH.'/views/tenant/attendance.php';
    }
}

class TenantHistoryController {
    public function index(): void {
        Auth::requireRole(ROLE_TENANT);
        $user=Auth::user(); $tenant=Tenant::findByUserId($user['id']);
        $history=Database::fetchAll("SELECT e.*,er.registration_status,er.registered_at,ra.attendance_status FROM events e JOIN event_registrations er ON er.event_id=e.id LEFT JOIN registration_attendances ra ON ra.event_registration_id=er.id WHERE er.tenant_id=? AND e.status IN ('COMPLETED','CANCELLED') AND er.deleted_at IS NULL ORDER BY e.event_start DESC",[$tenant['id']]);
        $pageTitle='Riwayat Event'; $currentPage='history';
        require ROOT_PATH.'/views/tenant/history.php';
    }
}

class TenantNotificationsController {
    public function index(): void {
        Auth::requireRole(ROLE_TENANT);
        $notifs=Notification::findByUser(Auth::user()['id'],50);
        $pageTitle='Notifikasi'; $currentPage='notifications';
        require ROOT_PATH.'/views/shared/notifications.php';
    }
    public function markRead(string $id): void { Auth::requireRole(ROLE_TENANT); verifyCsrf(); Notification::markRead($id); Response::json(['success'=>true]); }
    public function markAllRead(): void { Auth::requireRole(ROLE_TENANT); verifyCsrf(); Notification::markAllRead(Auth::user()['id']); flash('success','Semua notifikasi ditandai dibaca.'); Response::redirect('/tenant/notifications'); }
}
