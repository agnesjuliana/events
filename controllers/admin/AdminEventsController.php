<?php
require_once ROOT_PATH.'/models/Event.php';
require_once ROOT_PATH.'/models/Notification.php';
require_once ROOT_PATH.'/models/EventOrganizer.php';

class AdminEventsController {
    public function index(): void {
        Auth::requireRole(ROLE_ADMIN);
        $search=$_GET['search']??''; $status=$_GET['status']??''; $page=max(1,(int)($_GET['page']??1));
        $filters=array_filter(compact('search','status'));
        $total=Event::count($filters); $paging=paginate($total,$page);
        $events=Event::findAll($filters,$paging['per_page'],$paging['offset']);
        $flash=getFlash(); $pageTitle='Event'; $currentPage='events';
        require ROOT_PATH.'/views/admin/events/index.php';
    }
    public function show(string $id): void {
        Auth::requireRole(ROLE_ADMIN);
        $event=Event::findById($id); if(!$event) Response::abort(404);
        require_once ROOT_PATH.'/models/EventSlot.php';
        $slots=EventSlot::findByEvent($id);
        require_once ROOT_PATH.'/models/EventRegistration.php';
        $registrations=EventRegistration::findAll(['event_id'=>$id],10,0);
        $slotCounts=Event::countSlots($id);
        $pageTitle='Detail Event'; $currentPage='events';
        require ROOT_PATH.'/views/admin/events/show.php';
    }
    public function approve(string $id): void {
        Auth::requireRole(ROLE_ADMIN); verifyCsrf();
        $event=Event::findById($id); if(!$event) Response::abort(404);
        Event::approve($id,Auth::user()['id']);
        // Notify organizer
        $orgUser=Database::fetch("SELECT u.id FROM event_organizers eo JOIN users u ON eo.user_id=u.id WHERE eo.id=?",[$event['organizer_id']]);
        if($orgUser) Notification::create($orgUser['id'],"Event Disetujui","Event '{$event['name']}' telah disetujui oleh admin.",'SUCCESS','events',$id,BASE_URL.'/pic/events/'.$id);
        logActivity(Auth::user()['id'],'APPROVE_EVENT','events',$id,"Setujui event: {$event['name']}");
        flash('success','Event berhasil disetujui.');
        Response::redirect('/admin/events/'.$id);
    }
    public function reject(string $id): void {
        Auth::requireRole(ROLE_ADMIN); verifyCsrf();
        $event=Event::findById($id); if(!$event) Response::abort(404);
        $reason=trim($_POST['reason']??'');
        if(!$reason){ flash('error','Alasan penolakan wajib diisi.'); Response::redirect('/admin/events/'.$id); }
        Event::reject($id,Auth::user()['id'],$reason);
        $orgUser=Database::fetch("SELECT u.id FROM event_organizers eo JOIN users u ON eo.user_id=u.id WHERE eo.id=?",[$event['organizer_id']]);
        if($orgUser) Notification::create($orgUser['id'],"Event Ditolak","Event '{$event['name']}' ditolak. Alasan: $reason",'ERROR','events',$id);
        logActivity(Auth::user()['id'],'REJECT_EVENT','events',$id,"Tolak event: {$event['name']}");
        flash('success','Event ditolak.');
        Response::redirect('/admin/events/'.$id);
    }
    public function delete(string $id): void {
        Auth::requireRole(ROLE_ADMIN); verifyCsrf();
        Event::softDelete($id);
        logActivity(Auth::user()['id'],'DELETE_EVENT','events',$id,'Hapus event');
        flash('success','Event dihapus.');
        Response::redirect('/admin/events');
    }
}
