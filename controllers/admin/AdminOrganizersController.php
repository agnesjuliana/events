<?php
require_once ROOT_PATH.'/models/EventOrganizer.php';

class AdminOrganizersController {
    public function index(): void {
        Auth::requireRole(ROLE_ADMIN);
        $search=$_GET['search']??''; $page=max(1,(int)($_GET['page']??1));
        $filters=array_filter(compact('search'));
        $total=EventOrganizer::count($filters); $paging=paginate($total,$page);
        $organizers=EventOrganizer::findAll($filters,$paging['per_page'],$paging['offset']);
        $flash=getFlash(); $pageTitle='Event Organizer'; $currentPage='organizers';
        require ROOT_PATH.'/views/admin/organizers/index.php';
    }
    public function create(): void {
        Auth::requireRole(ROLE_ADMIN); $flash=getFlash(); $pageTitle='Tambah Organizer'; $currentPage='organizers';
        require ROOT_PATH.'/views/admin/organizers/create.php';
    }
    public function store(): void {
        Auth::requireRole(ROLE_ADMIN); verifyCsrf();
        $name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $orgName=trim($_POST['org_name']??'');
        $phone=trim($_POST['phone']??''); $address=trim($_POST['address']??''); $password=$_POST['password']??'';
        if(!$name||!$email||!$orgName||!$password){ flash('error','Semua field wajib diisi.'); Response::redirect('/admin/organizers/create'); }
        if(User::findByEmail($email)){ flash('error','Email sudah digunakan.'); Response::redirect('/admin/organizers/create'); }
        Database::beginTransaction();
        try{
            $uid=uuid4(); $oid=uuid4();
            require_once ROOT_PATH.'/models/User.php';
            User::create(['id'=>$uid,'name'=>$name,'email'=>$email,'password_hash'=>password_hash($password,PASSWORD_BCRYPT),'role'=>ROLE_PIC,'status'=>STATUS_ACTIVE]);
            EventOrganizer::create(['id'=>$oid,'user_id'=>$uid,'organization_name'=>$orgName,'contact_person'=>$name,'contact_phone'=>$phone,'address'=>$address?:'-']);
            Database::commit();
            logActivity(Auth::user()['id'],'CREATE_ORGANIZER','organizers',$oid,"Tambah PIC: $name");
            flash('success',"PIC Event $name berhasil ditambahkan.");
        }catch(Exception $e){ Database::rollback(); flash('error','Gagal: '.$e->getMessage()); }
        Response::redirect('/admin/organizers');
    }
    public function show(string $id): void {
        Auth::requireRole(ROLE_ADMIN);
        $org=EventOrganizer::findById($id); if(!$org) Response::abort(404);
        $events=Database::fetchAll("SELECT * FROM events WHERE organizer_id=? AND deleted_at IS NULL ORDER BY created_at DESC LIMIT 10",[$id]);
        $pageTitle='Detail Organizer'; $currentPage='organizers';
        require ROOT_PATH.'/views/admin/organizers/show.php';
    }
    public function edit(string $id): void {
        Auth::requireRole(ROLE_ADMIN);
        $org=EventOrganizer::findById($id); if(!$org) Response::abort(404);
        $flash=getFlash(); $pageTitle='Edit Organizer'; $currentPage='organizers';
        require ROOT_PATH.'/views/admin/organizers/edit.php';
    }
    public function update(string $id): void {
        Auth::requireRole(ROLE_ADMIN); verifyCsrf();
        $org=EventOrganizer::findById($id); if(!$org) Response::abort(404);
        EventOrganizer::update($id,['organization_name'=>trim($_POST['org_name']??''),'contact_phone'=>trim($_POST['phone']??''),'address'=>trim($_POST['address']??'')]);
        if(!empty($_POST['name'])) require_once ROOT_PATH.'/models/User.php'; User::update($org['user_id'],['name'=>trim($_POST['name']??'')]);
        logActivity(Auth::user()['id'],'UPDATE_ORGANIZER','organizers',$id,'Update PIC');
        flash('success','Data PIC Event berhasil diperbarui.');
        Response::redirect('/admin/organizers');
    }
    public function delete(string $id): void {
        Auth::requireRole(ROLE_ADMIN); verifyCsrf();
        EventOrganizer::softDelete($id);
        logActivity(Auth::user()['id'],'DELETE_ORGANIZER','organizers',$id,'Hapus PIC');
        flash('success','Organizer dihapus.');
        Response::redirect('/admin/organizers');
    }
}
