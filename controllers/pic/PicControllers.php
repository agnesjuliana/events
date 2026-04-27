<?php
require_once ROOT_PATH.'/models/Event.php';
require_once ROOT_PATH.'/models/EventOrganizer.php';
require_once ROOT_PATH.'/models/EventRegistration.php';
require_once ROOT_PATH.'/models/VenueBooking.php';
require_once ROOT_PATH.'/models/Venue.php';
require_once ROOT_PATH.'/models/EventSlot.php';
require_once ROOT_PATH.'/models/RegistrationSlot.php';
require_once ROOT_PATH.'/models/Notification.php';

class PicDashboardController {
    public function index(): void {
        Auth::requireRole(ROLE_PIC);
        $user=Auth::user();
        require_once ROOT_PATH.'/models/EventOrganizer.php';
        $org=EventOrganizer::findByUserId($user['id']);
        if(!$org){ flash('error','Profil organizer belum dibuat. Hubungi admin.'); Response::redirect('/auth/logout'); }
        $orgId=$org['id'];
        $stats=[
            'my_events'       =>(int)(Database::fetch("SELECT COUNT(*) as c FROM events WHERE organizer_id=? AND deleted_at IS NULL",[$orgId])['c']??0),
            'approved_events' =>(int)(Database::fetch("SELECT COUNT(*) as c FROM events WHERE organizer_id=? AND status='APPROVED' AND deleted_at IS NULL",[$orgId])['c']??0),
            'pending_regs'    =>(int)(Database::fetch("SELECT COUNT(*) as c FROM event_registrations er JOIN events e ON er.event_id=e.id WHERE e.organizer_id=? AND er.registration_status='PENDING' AND er.deleted_at IS NULL",[$orgId])['c']??0),
            'total_regs'      =>(int)(Database::fetch("SELECT COUNT(*) as c FROM event_registrations er JOIN events e ON er.event_id=e.id WHERE e.organizer_id=? AND er.deleted_at IS NULL",[$orgId])['c']??0),
        ];
        $recentEvents=Database::fetchAll("SELECT e.*,(SELECT COUNT(*) FROM event_registrations er WHERE er.event_id=e.id AND er.deleted_at IS NULL) as reg_count FROM events e WHERE e.organizer_id=? AND e.deleted_at IS NULL ORDER BY e.created_at DESC LIMIT 5",[$orgId]);
        $pendingRegs=Database::fetchAll("SELECT er.*,t.organization_name,u.name as tenant_user_name,e.name as event_name FROM event_registrations er JOIN events e ON er.event_id=e.id JOIN tenants t ON er.tenant_id=t.id JOIN users u ON t.user_id=u.id WHERE e.organizer_id=? AND er.registration_status='PENDING' AND er.deleted_at IS NULL ORDER BY er.registered_at DESC LIMIT 5",[$orgId]);
        $pageTitle='Dashboard'; $currentPage='dashboard';
        require ROOT_PATH.'/views/pic/dashboard.php';
    }
}

class PicEventsController {
    private function getOrg(): array {
        $org=EventOrganizer::findByUserId(Auth::user()['id']); if(!$org) Response::abort(403); return $org;
    }
    public function index(): void {
        Auth::requireRole(ROLE_PIC);
        $org=$this->getOrg();
        $status=$_GET['status']??''; $search=$_GET['search']??''; $page=max(1,(int)($_GET['page']??1));
        $filters=array_filter(['organizer_id'=>$org['id'],'status'=>$status,'search'=>$search]);
        $total=Event::count($filters); $paging=paginate($total,$page);
        $events=Event::findAll($filters,$paging['per_page'],$paging['offset']);
        $flash=getFlash(); $pageTitle='Event Saya'; $currentPage='events';
        require ROOT_PATH.'/views/pic/events/index.php';
    }
    public function create(): void {
        Auth::requireRole(ROLE_PIC); $this->getOrg();
        $venues=Venue::findActive();
        $flash=getFlash(); $pageTitle='Buat Event'; $currentPage='events';
        require ROOT_PATH.'/views/pic/events/create.php';
    }
    public function store(): void {
        Auth::requireRole(ROLE_PIC); verifyCsrf();
        $org=$this->getOrg();
        $venueType=$_POST['venue_type']??VENUE_INTERNAL;
        $data=['organizer_id'=>$org['id'],'name'=>trim($_POST['name']??''),'description'=>trim($_POST['description']??''),'venue_type'=>$venueType,'event_start'=>$_POST['event_start']??null,'event_end'=>$_POST['event_end']??null,'slot_size'=>(int)($_POST['slot_size']??0),'capacity'=>(int)($_POST['capacity']??0),'registration_deadline'=>$_POST['registration_deadline']??null,'status'=>EVENT_DRAFT];
        if(!$data['name']||!$data['event_start']||!$data['event_end']){ flash('error','Nama, tanggal mulai, dan tanggal selesai wajib diisi.'); Response::redirect('/pic/events/create'); }
        if($venueType===VENUE_INTERNAL) $data['venue_id']=$_POST['venue_id']??null;
        else { $data['external_venue_name']=trim($_POST['external_venue_name']??''); $data['external_venue_address']=trim($_POST['external_venue_address']??''); $data['external_venue_capacity']=(int)($_POST['external_venue_capacity']??0); }
        if(!empty($_FILES['banner']['name'])){ try{ $data['banner_url']=uploadFile($_FILES['banner'],'events'); }catch(Exception $e){ flash('error',$e->getMessage()); Response::redirect('/pic/events/create'); } }
        $id=Event::create($data);
        logActivity(Auth::user()['id'],'CREATE_EVENT','events',$id,"Buat event: {$data['name']}");
        flash('success',"Event '{$data['name']}' berhasil dibuat. Ajukan ke admin untuk persetujuan.");
        Response::redirect('/pic/events/'.$id);
    }
    public function show(string $id): void {
        Auth::requireRole(ROLE_PIC);
        $org=$this->getOrg();
        $event=Event::findById($id); if(!$event||$event['organizer_id']!==$org['id']) Response::abort(403);
        $slots=EventSlot::findByEvent($id); $slotCounts=Event::countSlots($id);
        $registrations=EventRegistration::findAll(['event_id'=>$id],10,0);
        $pageTitle=$event['name']; $currentPage='events';
        require ROOT_PATH.'/views/pic/events/show.php';
    }
    public function edit(string $id): void {
        Auth::requireRole(ROLE_PIC);
        $org=$this->getOrg();
        $event=Event::findById($id); if(!$event||$event['organizer_id']!==$org['id']) Response::abort(403);
        if(!in_array($event['status'],[EVENT_DRAFT,EVENT_REJECTED])){ flash('error','Event tidak dapat diedit pada status ini.'); Response::redirect('/pic/events/'.$id); }
        $venues=Venue::findActive();
        $flash=getFlash(); $pageTitle='Edit Event'; $currentPage='events';
        require ROOT_PATH.'/views/pic/events/edit.php';
    }
    public function update(string $id): void {
        Auth::requireRole(ROLE_PIC); verifyCsrf();
        $org=$this->getOrg();
        $event=Event::findById($id); if(!$event||$event['organizer_id']!==$org['id']) Response::abort(403);
        $venueType=$_POST['venue_type']??VENUE_INTERNAL;
        $data=['name'=>trim($_POST['name']??''),'description'=>trim($_POST['description']??''),'venue_type'=>$venueType,'event_start'=>$_POST['event_start']??null,'event_end'=>$_POST['event_end']??null,'slot_size'=>(int)($_POST['slot_size']??0),'capacity'=>(int)($_POST['capacity']??0),'registration_deadline'=>$_POST['registration_deadline']??null];
        if($venueType===VENUE_INTERNAL) $data['venue_id']=$_POST['venue_id']??null;
        else { $data['external_venue_name']=trim($_POST['external_venue_name']??''); $data['external_venue_address']=trim($_POST['external_venue_address']??''); }
        if(!empty($_FILES['banner']['name'])){ try{ $data['banner_url']=uploadFile($_FILES['banner'],'events'); }catch(Exception $e){ flash('error',$e->getMessage()); Response::redirect('/pic/events/'.$id.'/edit'); } }
        Event::update($id,$data);
        logActivity(Auth::user()['id'],'UPDATE_EVENT','events',$id,"Update event");
        flash('success','Event berhasil diperbarui.');
        Response::redirect('/pic/events/'.$id);
    }
    public function submitForApproval(string $id): void {
        Auth::requireRole(ROLE_PIC); verifyCsrf();
        $org=$this->getOrg();
        $event=Event::findById($id); if(!$event||$event['organizer_id']!==$org['id']) Response::abort(403);
        Event::update($id,['status'=>EVENT_PENDING_APPROVAL]);
        logActivity(Auth::user()['id'],'SUBMIT_EVENT','events',$id,"Ajukan event untuk persetujuan");
        flash('success','Event berhasil diajukan ke admin untuk persetujuan.');
        Response::redirect('/pic/events/'.$id);
    }
    public function cancel(string $id): void {
        Auth::requireRole(ROLE_PIC); verifyCsrf();
        $org=$this->getOrg();
        $event=Event::findById($id); if(!$event||$event['organizer_id']!==$org['id']) Response::abort(403);
        Event::update($id,['status'=>EVENT_CANCELLED]);
        logActivity(Auth::user()['id'],'CANCEL_EVENT','events',$id,"Batalkan event");
        flash('success','Event dibatalkan.');
        Response::redirect('/pic/events');
    }
}

class PicVenueBookingsController {
    private function getOrg(): array {
        $org=EventOrganizer::findByUserId(Auth::user()['id']); if(!$org) Response::abort(403); return $org;
    }
    public function index(): void {
        Auth::requireRole(ROLE_PIC);
        $org=$this->getOrg();
        $status=$_GET['status']??''; $page=max(1,(int)($_GET['page']??1));
        $filters=array_filter(['organizer_id'=>$org['id'],'status'=>$status]);
        $total=VenueBooking::count($filters); $paging=paginate($total,$page);
        $bookings=VenueBooking::findAll($filters,$paging['per_page'],$paging['offset']);
        $flash=getFlash(); $pageTitle='Pemesanan Venue'; $currentPage='venue-bookings';
        require ROOT_PATH.'/views/pic/venue_bookings/index.php';
    }
    public function create(): void {
        Auth::requireRole(ROLE_PIC); $this->getOrg();
        $venues=Venue::findActive();
        $myEvents=Database::fetchAll("SELECT id,name FROM events WHERE organizer_id=? AND deleted_at IS NULL",[$this->getOrg()['id']]);
        $flash=getFlash(); $pageTitle='Buat Pemesanan Venue'; $currentPage='venue-bookings';
        require ROOT_PATH.'/views/pic/venue_bookings/create.php';
    }
    public function store(): void {
        Auth::requireRole(ROLE_PIC); verifyCsrf();
        $org=$this->getOrg();
        $data=['organizer_id'=>$org['id'],'venue_id'=>trim($_POST['venue_id']??''),'event_id'=>trim($_POST['event_id']??'')?:null,'booking_start'=>$_POST['booking_start']??null,'booking_end'=>$_POST['booking_end']??null,'notes'=>trim($_POST['notes']??''),'status'=>BOOKING_PENDING];
        if(!$data['venue_id']||!$data['booking_start']||!$data['booking_end']){ flash('error','Venue dan tanggal booking wajib diisi.'); Response::redirect('/pic/venue-bookings/create'); }
        $id=VenueBooking::create($data);
        logActivity(Auth::user()['id'],'CREATE_BOOKING','venue_bookings',$id,'Ajukan booking venue');
        flash('success','Pemesanan venue berhasil diajukan. Menunggu persetujuan admin.');
        Response::redirect('/pic/venue-bookings/'.$id);
    }
    public function show(string $id): void {
        Auth::requireRole(ROLE_PIC);
        $org=$this->getOrg();
        $booking=VenueBooking::findById($id); if(!$booking||$booking['organizer_id']!==$org['id']) Response::abort(403);
        $pageTitle='Detail Booking Venue'; $currentPage='venue-bookings';
        require ROOT_PATH.'/views/pic/venue_bookings/show.php';
    }
    public function cancel(string $id): void {
        Auth::requireRole(ROLE_PIC); verifyCsrf();
        $org=$this->getOrg();
        $booking=VenueBooking::findById($id); if(!$booking||$booking['organizer_id']!==$org['id']) Response::abort(403);
        VenueBooking::update($id,['status'=>BOOKING_CANCELLED]);
        flash('success','Pemesanan dibatalkan.');
        Response::redirect('/pic/venue-bookings');
    }
}

class PicEventSlotsController {
    private function getOrg(): array {
        $org=EventOrganizer::findByUserId(Auth::user()['id']); if(!$org) Response::abort(403); return $org;
    }
    private function guardEvent(string $eventId): array {
        $org=$this->getOrg();
        $event=Event::findById($eventId); if(!$event||$event['organizer_id']!==$org['id']) Response::abort(403);
        return $event;
    }
    public function selectEvent(): void {
        Auth::requireRole(ROLE_PIC);
        $org=$this->getOrg();
        $events=Database::fetchAll("SELECT id,name,event_start,status FROM events WHERE organizer_id=? AND status IN ('APPROVED','ONGOING') AND deleted_at IS NULL ORDER BY event_start DESC",[$org['id']]);
        $pageTitle='Pilih Event untuk Kelola Slot'; $currentPage='event-slots';
        require ROOT_PATH.'/views/pic/event_slots/select_event.php';
    }
    public function index(string $eventId): void {
        Auth::requireRole(ROLE_PIC);
        $event=$this->guardEvent($eventId);
        $slots=EventSlot::findByEvent($eventId);
        $flash=getFlash(); $pageTitle="Slot — {$event['name']}"; $currentPage='event-slots';
        require ROOT_PATH.'/views/pic/event_slots/index.php';
    }
    public function store(string $eventId): void {
        Auth::requireRole(ROLE_PIC); verifyCsrf();
        $event=$this->guardEvent($eventId);
        if(!empty($_POST['types']) && is_array($_POST['types'])){
            $count = EventSlot::bulkCreateMultipleTypes($eventId, $_POST['types']);
            flash('success', $count.' slot berhasil dibuat dari '.count($_POST['types']).' tipe.');
        } else if(!empty($_POST['bulk_count'])&&(int)$_POST['bulk_count']>0){
            EventSlot::bulkCreate($eventId,(int)$_POST['bulk_count'],(float)($_POST['price']??0));
            flash('success',(int)$_POST['bulk_count'].' slot berhasil dibuat.');
        } else {
            EventSlot::create(['event_id'=>$eventId,'slot_number'=>(int)($_POST['slot_number']??1),'slot_label'=>trim($_POST['slot_label']??''),'slot_width'=>(float)($_POST['slot_width']??0),'slot_long'=>(float)($_POST['slot_long']??0),'price'=>(float)($_POST['price']??0),'is_booked'=>0]);
            flash('success','Slot berhasil ditambahkan.');
        }
        Response::redirect('/pic/event-slots/'.$eventId);
    }
    public function update(string $id): void {
        Auth::requireRole(ROLE_PIC); verifyCsrf();
        $slot=EventSlot::findById($id); if(!$slot) Response::abort(404);
        $this->guardEvent($slot['event_id']);
        EventSlot::update($id,['slot_label'=>trim($_POST['slot_label']??''),'slot_width'=>(float)($_POST['slot_width']??0),'slot_long'=>(float)($_POST['slot_long']??0),'price'=>(float)($_POST['price']??0)]);
        flash('success','Slot diperbarui.');
        Response::redirect('/pic/event-slots/'.$slot['event_id']);
    }
    public function delete(string $id): void {
        Auth::requireRole(ROLE_PIC); verifyCsrf();
        $slot=EventSlot::findById($id); if(!$slot) Response::abort(404);
        $this->guardEvent($slot['event_id']);
        if($slot['is_booked']){ flash('error','Slot sudah dipesan, tidak dapat dihapus.'); Response::redirect('/pic/event-slots/'.$slot['event_id']); }
        EventSlot::softDelete($id);
        flash('success','Slot dihapus.');
        Response::redirect('/pic/event-slots/'.$slot['event_id']);
    }
}

class PicRegistrationsController {
    private function getOrg(): array {
        $org=EventOrganizer::findByUserId(Auth::user()['id']); if(!$org) Response::abort(403); return $org;
    }
    public function index(): void {
        Auth::requireRole(ROLE_PIC);
        $org=$this->getOrg(); $status=$_GET['status']??''; $eventId=$_GET['event_id']??''; $page=max(1,(int)($_GET['page']??1));
        $filters=array_filter(['organizer_id'=>$org['id'],'status'=>$status,'event_id'=>$eventId]);
        $total=EventRegistration::count($filters); $paging=paginate($total,$page);
        $registrations=EventRegistration::findAll($filters,$paging['per_page'],$paging['offset']);
        $myEvents=Database::fetchAll("SELECT id,name FROM events WHERE organizer_id=? AND deleted_at IS NULL",[$org['id']]);
        $flash=getFlash(); $pageTitle='Pendaftaran'; $currentPage='registrations';
        require ROOT_PATH.'/views/pic/registrations/index.php';
    }
    public function show(string $id): void {
        Auth::requireRole(ROLE_PIC);
        $org=$this->getOrg();
        $reg=EventRegistration::findById($id); if(!$reg) Response::abort(404);
        $event=Event::findById($reg['event_id']); if(!$event||$event['organizer_id']!==$org['id']) Response::abort(403);
        require_once ROOT_PATH.'/models/RegistrationDocument.php';
        $documents=RegistrationDocument::findByRegistration($id);
        require_once ROOT_PATH.'/models/RegistrationSlot.php';
        $slots=RegistrationSlot::findByRegistration($id);
        $pageTitle='Detail Pendaftaran'; $currentPage='registrations';
        require ROOT_PATH.'/views/pic/registrations/show.php';
    }
    public function approve(string $id): void {
        Auth::requireRole(ROLE_PIC); verifyCsrf();
        $org=$this->getOrg();
        $reg=EventRegistration::findById($id); if(!$reg) Response::abort(404);
        $event=Event::findById($reg['event_id']); if(!$event||$event['organizer_id']!==$org['id']) Response::abort(403);
        EventRegistration::approve($id,Auth::user()['id']);
        $tUser=Database::fetch("SELECT u.id FROM tenants t JOIN users u ON t.user_id=u.id WHERE t.id=?",[$reg['tenant_id']]);
        if($tUser) Notification::create($tUser['id'],"Pendaftaran Disetujui","Pendaftaran Anda untuk '{$reg['event_name']}' disetujui!",'SUCCESS','registrations',$id,BASE_URL.'/tenant/registrations/'.$id);
        flash('success','Pendaftaran disetujui.');
        Response::redirect('/pic/registrations/'.$id);
    }
    public function reject(string $id): void {
        Auth::requireRole(ROLE_PIC); verifyCsrf();
        $org=$this->getOrg();
        $reg=EventRegistration::findById($id); if(!$reg) Response::abort(404);
        $event=Event::findById($reg['event_id']); if(!$event||$event['organizer_id']!==$org['id']) Response::abort(403);
        $reason=trim($_POST['reason']??'');
        if(!$reason){ flash('error','Alasan wajib diisi.'); Response::redirect('/pic/registrations/'.$id); }
        EventRegistration::reject($id,Auth::user()['id'],$reason);
        $tUser=Database::fetch("SELECT u.id FROM tenants t JOIN users u ON t.user_id=u.id WHERE t.id=?",[$reg['tenant_id']]);
        if($tUser) Notification::create($tUser['id'],"Pendaftaran Ditolak","Pendaftaran untuk '{$reg['event_name']}' ditolak. Alasan: $reason",'ERROR','registrations',$id);
        flash('success','Pendaftaran ditolak.');
        Response::redirect('/pic/registrations/'.$id);
    }
}
