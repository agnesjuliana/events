<?php
require_once ROOT_PATH.'/models/VenueBooking.php';
require_once ROOT_PATH.'/models/Notification.php';

class AdminVenueBookingsController {
    public function index(): void {
        Auth::requireRole(ROLE_ADMIN);
        $status=$_GET['status']??''; $page=max(1,(int)($_GET['page']??1));
        $filters=array_filter(compact('status'));
        $total=VenueBooking::count($filters); $paging=paginate($total,$page);
        $bookings=VenueBooking::findAll($filters,$paging['per_page'],$paging['offset']);
        $flash=getFlash(); $pageTitle='Pemesanan Venue'; $currentPage='venue-bookings';
        require ROOT_PATH.'/views/admin/venue_bookings/index.php';
    }
    public function show(string $id): void {
        Auth::requireRole(ROLE_ADMIN);
        $booking=VenueBooking::findById($id); if(!$booking) Response::abort(404);
        $pageTitle='Detail Pemesanan Venue'; $currentPage='venue-bookings';
        require ROOT_PATH.'/views/admin/venue_bookings/show.php';
    }
    public function approve(string $id): void {
        Auth::requireRole(ROLE_ADMIN); verifyCsrf();
        $booking=VenueBooking::findById($id); if(!$booking) Response::abort(404);
        $finalPrice=(float)($_POST['final_price']??0);
        VenueBooking::approve($id,Auth::user()['id'],$finalPrice);
        $orgUser=Database::fetch("SELECT u.id FROM event_organizers eo JOIN users u ON eo.user_id=u.id WHERE eo.id=?",[$booking['organizer_id']]);
        if($orgUser) Notification::create($orgUser['id'],"Booking Venue Disetujui","Pemesanan venue '{$booking['venue_name']}' telah disetujui.",'SUCCESS','venue_bookings',$id,BASE_URL.'/pic/venue-bookings/'.$id);
        logActivity(Auth::user()['id'],'APPROVE_BOOKING','venue_bookings',$id,'Setujui booking venue');
        flash('success','Pemesanan venue disetujui.');
        Response::redirect('/admin/venue-bookings/'.$id);
    }
    public function reject(string $id): void {
        Auth::requireRole(ROLE_ADMIN); verifyCsrf();
        $booking=VenueBooking::findById($id); if(!$booking) Response::abort(404);
        $reason=trim($_POST['reason']??'');
        if(!$reason){ flash('error','Alasan wajib diisi.'); Response::redirect('/admin/venue-bookings/'.$id); }
        VenueBooking::reject($id,Auth::user()['id'],$reason);
        $orgUser=Database::fetch("SELECT u.id FROM event_organizers eo JOIN users u ON eo.user_id=u.id WHERE eo.id=?",[$booking['organizer_id']]);
        if($orgUser) Notification::create($orgUser['id'],"Booking Venue Ditolak","Pemesanan venue ditolak. Alasan: $reason",'ERROR','venue_bookings',$id);
        logActivity(Auth::user()['id'],'REJECT_BOOKING','venue_bookings',$id,'Tolak booking venue');
        flash('success','Pemesanan venue ditolak.');
        Response::redirect('/admin/venue-bookings/'.$id);
    }
}
