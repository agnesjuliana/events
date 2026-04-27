<?php
require_once ROOT_PATH . '/models/User.php';

class AdminUsersController {
    public function index(): void {
        Auth::requireRole(ROLE_ADMIN);
        $search  = $_GET['search'] ?? '';
        $role    = $_GET['role'] ?? '';
        $status  = $_GET['status'] ?? '';
        $page    = max(1, (int)($_GET['page'] ?? 1));
        $filters = array_filter(compact('search','role','status'));
        $total   = User::count($filters);
        $paging  = paginate($total, $page);
        $users   = User::findAll($filters, $paging['per_page'], $paging['offset']);

        $flash = getFlash();
        $pageTitle = 'Pengguna'; $currentPage = 'users';
        require ROOT_PATH . '/views/admin/users/index.php';
    }

    public function create(): void {
        Auth::requireRole(ROLE_ADMIN);
        $flash = getFlash();
        $pageTitle = 'Tambah Pengguna'; $currentPage = 'users';
        require ROOT_PATH . '/views/admin/users/create.php';
    }

    public function store(): void {
        Auth::requireRole(ROLE_ADMIN);
        verifyCsrf();
        $name     = trim($_POST['name'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $role     = $_POST['role'] ?? '';
        $password = $_POST['password'] ?? '';
        $status   = $_POST['status'] ?? STATUS_ACTIVE;

        if (!$name || !$email || !$role || !$password) { flash('error','Semua field wajib diisi.'); Response::redirect('/admin/users/create'); }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { flash('error','Email tidak valid.'); Response::redirect('/admin/users/create'); }
        if (User::findByEmail($email)) { flash('error','Email sudah digunakan.'); Response::redirect('/admin/users/create'); }
        if (strlen($password) < 6) { flash('error','Password minimal 6 karakter.'); Response::redirect('/admin/users/create'); }

        $userId = uuid4();
        Database::beginTransaction();
        try {
            User::create(['id'=>$userId,'name'=>$name,'email'=>$email,'password_hash'=>password_hash($password,PASSWORD_BCRYPT),'role'=>$role,'status'=>$status]);
            if($role===ROLE_PIC){ require_once ROOT_PATH.'/models/EventOrganizer.php'; EventOrganizer::create(['id'=>uuid4(),'user_id'=>$userId,'organization_name'=>trim($_POST['org_name']??$name),'contact_person'=>$name,'contact_phone'=>trim($_POST['phone']??''),'address'=>trim($_POST['address']??'-')]); }
            if($role===ROLE_TENANT){ require_once ROOT_PATH.'/models/Tenant.php'; Tenant::create(['id'=>uuid4(),'user_id'=>$userId,'organization_name'=>trim($_POST['org_name']??$name),'contact_person'=>$name,'contact_phone'=>trim($_POST['phone']??''),'address'=>trim($_POST['address']??'-'),'registration_status'=>TENANT_APPROVED]); }
            Database::commit();
            logActivity(Auth::user()['id'],'CREATE_USER','users',$userId,"Membuat pengguna: $name");
            flash('success',"Pengguna $name berhasil ditambahkan.");
        } catch(Exception $e){ Database::rollback(); flash('error','Gagal menyimpan: '.$e->getMessage()); }
        Response::redirect('/admin/users');
    }

    public function show(string $id): void {
        Auth::requireRole(ROLE_ADMIN);
        $user = User::findById($id); if(!$user) Response::abort(404);
        $pageTitle='Detail Pengguna'; $currentPage='users';
        require ROOT_PATH.'/views/admin/users/show.php';
    }

    public function edit(string $id): void {
        Auth::requireRole(ROLE_ADMIN);
        $user = User::findById($id); if(!$user) Response::abort(404);
        $flash = getFlash();
        $pageTitle='Edit Pengguna'; $currentPage='users';
        require ROOT_PATH.'/views/admin/users/edit.php';
    }

    public function update(string $id): void {
        Auth::requireRole(ROLE_ADMIN);
        verifyCsrf();
        $user = User::findById($id); if(!$user) Response::abort(404);
        $data=['name'=>trim($_POST['name']??''),'email'=>trim($_POST['email']??''),'status'=>$_POST['status']??STATUS_ACTIVE];
        if(!empty($_POST['password'])) $data['password_hash']=password_hash($_POST['password'],PASSWORD_BCRYPT);
        User::update($id,$data);
        logActivity(Auth::user()['id'],'UPDATE_USER','users',$id,"Update pengguna: {$data['name']}");
        flash('success','Data pengguna berhasil diperbarui.');
        Response::redirect('/admin/users');
    }

    public function toggleStatus(string $id): void {
        Auth::requireRole(ROLE_ADMIN);
        verifyCsrf();
        $user = User::findById($id); if(!$user) Response::abort(404);
        $newStatus = $user['status']===STATUS_ACTIVE ? STATUS_SUSPENDED : STATUS_ACTIVE;
        User::update($id,['status'=>$newStatus]);
        flash('success','Status pengguna berhasil diubah.');
        Response::redirect('/admin/users');
    }

    public function delete(string $id): void {
        Auth::requireRole(ROLE_ADMIN);
        verifyCsrf();
        if($id === Auth::user()['id']){ flash('error','Tidak dapat menghapus akun sendiri.'); Response::redirect('/admin/users'); }
        User::softDelete($id);
        logActivity(Auth::user()['id'],'DELETE_USER','users',$id,'Hapus pengguna');
        flash('success','Pengguna berhasil dihapus.');
        Response::redirect('/admin/users');
    }
}
