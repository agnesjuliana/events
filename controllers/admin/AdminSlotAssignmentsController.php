<?php
require_once ROOT_PATH.'/models/RegistrationSlot.php';
require_once ROOT_PATH.'/models/EventSlot.php';
require_once ROOT_PATH.'/models/EventRegistration.php';
require_once ROOT_PATH.'/models/Notification.php';

class AdminSlotAssignmentsController {
    public function index(): void {
        Auth::requireRole(ROLE_ADMIN);
        $eventId=$_GET['event_id']??''; $page=max(1,(int)($_GET['page']??1));
        // Get approved registrations without slot assignment
        $filters=array_filter(['event_id'=>$eventId,'status'=>'APPROVED']);
        $total=EventRegistration::count($filters); $paging=paginate($total,$page);
        $registrations=EventRegistration::findAll($filters,$paging['per_page'],$paging['offset']);
        $events=Database::fetchAll("SELECT id,name FROM events WHERE status='APPROVED' AND deleted_at IS NULL ORDER BY event_start DESC");
        $flash=getFlash(); $pageTitle='Penugasan Slot'; $currentPage='slot-assignments';
        require ROOT_PATH.'/views/admin/slot_assignments/index.php';
    }
    public function show(string $regId): void {
        Auth::requireRole(ROLE_ADMIN);
        $reg=EventRegistration::findById($regId); if(!$reg) Response::abort(404);
        $assignedSlots=RegistrationSlot::findByRegistration($regId);
        $availableSlots=EventSlot::findAvailableByEvent($reg['event_id']);
        $pageTitle='Penugasan Slot'; $currentPage='slot-assignments';
        require ROOT_PATH.'/views/admin/slot_assignments/show.php';
    }
    public function assign(): void {
        Auth::requireRole(ROLE_ADMIN); verifyCsrf();
        $regId=trim($_POST['registration_id']??''); $slotId=trim($_POST['slot_id']??'');
        if(!$regId||!$slotId){ flash('error','Data tidak lengkap.'); Response::back(); }
        $reg=EventRegistration::findById($regId); if(!$reg) Response::abort(404);
        $slot=EventSlot::findById($slotId); if(!$slot||$slot['is_booked']){ flash('error','Slot tidak tersedia.'); Response::redirect('/admin/slot-assignments/'.$regId); }
        Database::beginTransaction();
        try{
            RegistrationSlot::create(['event_registration_id'=>$regId,'slot_id'=>$slotId,'status'=>SLOT_CONFIRMED,'assigned_by'=>Auth::user()['id']]);
            EventSlot::markBooked($slotId,true);
            // Notify tenant
            $tUser=Database::fetch("SELECT u.id FROM tenants t JOIN users u ON t.user_id=u.id WHERE t.id=?",[$reg['tenant_id']]);
            if($tUser) Notification::create($tUser['id'],"Slot Ditetapkan","Anda telah ditetapkan ke slot #{$slot['slot_number']} untuk event '{$reg['event_name']}'.",'SUCCESS','slot_assignments',$regId,BASE_URL.'/tenant/slots');
            Database::commit();
            logActivity(Auth::user()['id'],'ASSIGN_SLOT','slot_assignments',$regId,"Tetapkan slot #{$slot['slot_number']}");
            flash('success',"Slot #{$slot['slot_number']} berhasil ditetapkan.");
        }catch(Exception $e){ Database::rollback(); flash('error','Gagal: '.$e->getMessage()); }
        Response::redirect('/admin/slot-assignments/'.$regId);
    }
    public function cancel(string $id): void {
        Auth::requireRole(ROLE_ADMIN); verifyCsrf();
        $rs=RegistrationSlot::findById($id); if(!$rs) Response::abort(404);
        RegistrationSlot::cancel($id);
        EventSlot::markBooked($rs['slot_id'],false);
        logActivity(Auth::user()['id'],'CANCEL_SLOT','slot_assignments',$id,'Batalkan penugasan slot');
        flash('success','Penugasan slot dibatalkan.');
        Response::redirect('/admin/slot-assignments/'.$rs['event_registration_id']);
    }
}
