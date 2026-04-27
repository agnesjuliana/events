<?php
require_once ROOT_PATH . '/models/Tenant.php';
require_once ROOT_PATH . '/models/Notification.php';

class AdminTenantsController {
    public function index(): void {
        Auth::requireRole(ROLE_ADMIN);
        $search=$_GET['search']??''; $status=$_GET['status']??''; $page=max(1,(int)($_GET['page']??1));
        $filters=array_filter(compact('search','status'));
        $total=Tenant::count($filters); $paging=paginate($total,$page);
        $tenants=Tenant::findAll($filters,$paging['per_page'],$paging['offset']);
        $flash=getFlash();
        $pageTitle='Tenant'; $currentPage='tenants';
        require ROOT_PATH.'/views/admin/tenants/index.php';
    }
    public function show(string $id): void {
        Auth::requireRole(ROLE_ADMIN);
        $tenant=Tenant::findById($id); if(!$tenant) Response::abort(404);
        require_once ROOT_PATH.'/models/RegistrationDocument.php';
        $documents=RegistrationDocument::findByTenant($id);
        require_once ROOT_PATH.'/models/EventRegistration.php';
        $registrations=EventRegistration::findAll(['tenant_id'=>$id],5,0);
        $pageTitle='Detail Tenant'; $currentPage='tenants';
        require ROOT_PATH.'/views/admin/tenants/show.php';
    }
    public function approve(string $id): void {
        Auth::requireRole(ROLE_ADMIN);
        verifyCsrf();
        $tenant=Tenant::findById($id); if(!$tenant) Response::abort(404);
        Tenant::approve($id,Auth::user()['id']);
        Notification::create($tenant['user_id'],'Pendaftaran Disetujui','Selamat! Pendaftaran tenant Anda telah disetujui. Anda sekarang dapat mendaftar ke event.','SUCCESS','tenants',$id,BASE_URL.'/tenant/dashboard');
        logActivity(Auth::user()['id'],'APPROVE_TENANT','tenants',$id,"Setujui tenant: {$tenant['organization_name']}");
        flash('success','Tenant berhasil disetujui.');
        Response::redirect('/admin/tenants');
    }
    public function reject(string $id): void {
        Auth::requireRole(ROLE_ADMIN);
        verifyCsrf();
        $tenant=Tenant::findById($id); if(!$tenant) Response::abort(404);
        $reason=trim($_POST['reason']??'');
        if(!$reason){ flash('error','Alasan penolakan wajib diisi.'); Response::redirect('/admin/tenants/'.$id); }
        Tenant::reject($id,Auth::user()['id'],$reason);
        Notification::create($tenant['user_id'],'Pendaftaran Ditolak','Mohon maaf, pendaftaran tenant Anda ditolak. Alasan: '.$reason,'ERROR','tenants',$id);
        logActivity(Auth::user()['id'],'REJECT_TENANT','tenants',$id,"Tolak tenant: {$tenant['organization_name']}");
        flash('success','Tenant ditolak.');
        Response::redirect('/admin/tenants');
    }
    public function delete(string $id): void {
        Auth::requireRole(ROLE_ADMIN);
        verifyCsrf();
        Tenant::softDelete($id);
        logActivity(Auth::user()['id'],'DELETE_TENANT','tenants',$id,'Hapus tenant');
        flash('success','Tenant berhasil dihapus.');
        Response::redirect('/admin/tenants');
    }
}
