<?php
require_once ROOT_PATH.'/models/Venue.php';

class AdminVenuesController {
    public function index(): void {
        Auth::requireRole(ROLE_ADMIN);
        $search=$_GET['search']??''; $status=$_GET['status']??''; $page=max(1,(int)($_GET['page']??1));
        $filters=array_filter(compact('search','status'));
        $total=Venue::count($filters); $paging=paginate($total,$page);
        $venues=Venue::findAll($filters,$paging['per_page'],$paging['offset']);
        $flash=getFlash(); $pageTitle='Venue'; $currentPage='venues';
        require ROOT_PATH.'/views/admin/venues/index.php';
    }
    public function create(): void {
        Auth::requireRole(ROLE_ADMIN);
        $flash=getFlash(); $pageTitle='Tambah Venue'; $currentPage='venues';
        require ROOT_PATH.'/views/admin/venues/create.php';
    }
    public function store(): void {
        Auth::requireRole(ROLE_ADMIN); verifyCsrf();
        $data=['name'=>trim($_POST['name']??''),'address'=>trim($_POST['address']??''),'capacity'=>(int)($_POST['capacity']??0),'description'=>trim($_POST['description']??''),'facilities'=>trim($_POST['facilities']??''),'lowest_price'=>(float)($_POST['lowest_price']??0),'highest_price'=>(float)($_POST['highest_price']??0),'available_from'=>$_POST['available_from']??null,'available_to'=>$_POST['available_to']??null,'status'=>$_POST['status']??'ACTIVE','created_by'=>Auth::user()['id']];
        if(!$data['name']||!$data['address']){ flash('error','Nama dan alamat venue wajib diisi.'); Response::redirect('/admin/venues/create'); }
        if(!empty($_FILES['image']['name'])){ try{ $data['image_url']=uploadFile($_FILES['image'],'venues'); }catch(Exception $e){ flash('error',$e->getMessage()); Response::redirect('/admin/venues/create'); } }
        $id=Venue::create($data);
        logActivity(Auth::user()['id'],'CREATE_VENUE','venues',$id,"Tambah venue: {$data['name']}");
        flash('success',"Venue {$data['name']} berhasil ditambahkan.");
        Response::redirect('/admin/venues');
    }
    public function show(string $id): void {
        Auth::requireRole(ROLE_ADMIN);
        $venue=Venue::findById($id); if(!$venue) Response::abort(404);
        $bookings=Database::fetchAll("SELECT vb.*,eo.organization_name,e.name as event_name FROM venue_bookings vb LEFT JOIN event_organizers eo ON vb.organizer_id=eo.id LEFT JOIN events e ON vb.event_id=e.id WHERE vb.venue_id=? AND vb.deleted_at IS NULL ORDER BY vb.booking_start DESC LIMIT 10",[$id]);
        $pageTitle='Detail Venue'; $currentPage='venues';
        require ROOT_PATH.'/views/admin/venues/show.php';
    }
    public function edit(string $id): void {
        Auth::requireRole(ROLE_ADMIN);
        $venue=Venue::findById($id); if(!$venue) Response::abort(404);
        $flash=getFlash(); $pageTitle='Edit Venue'; $currentPage='venues';
        require ROOT_PATH.'/views/admin/venues/edit.php';
    }
    public function update(string $id): void {
        Auth::requireRole(ROLE_ADMIN); verifyCsrf();
        $venue=Venue::findById($id); if(!$venue) Response::abort(404);
        $data=['name'=>trim($_POST['name']??''),'address'=>trim($_POST['address']??''),'capacity'=>(int)($_POST['capacity']??0),'description'=>trim($_POST['description']??''),'facilities'=>trim($_POST['facilities']??''),'lowest_price'=>(float)($_POST['lowest_price']??0),'highest_price'=>(float)($_POST['highest_price']??0),'available_from'=>$_POST['available_from']??null,'available_to'=>$_POST['available_to']??null,'status'=>$_POST['status']??'ACTIVE'];
        if(!empty($_FILES['image']['name'])){try{$data['image_url']=uploadFile($_FILES['image'],'venues');}catch(Exception $e){flash('error',$e->getMessage());Response::redirect('/admin/venues/'.$id.'/edit');}}
        Venue::update($id,$data);
        logActivity(Auth::user()['id'],'UPDATE_VENUE','venues',$id,"Update venue: {$data['name']}");
        flash('success','Venue berhasil diperbarui.');
        Response::redirect('/admin/venues');
    }
    public function delete(string $id): void {
        Auth::requireRole(ROLE_ADMIN); verifyCsrf();
        Venue::softDelete($id);
        logActivity(Auth::user()['id'],'DELETE_VENUE','venues',$id,'Hapus venue');
        flash('success','Venue berhasil dihapus.');
        Response::redirect('/admin/venues');
    }
}
