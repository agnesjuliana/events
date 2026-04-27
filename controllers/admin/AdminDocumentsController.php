<?php
require_once ROOT_PATH.'/models/RegistrationDocument.php';

class AdminDocumentsController {
    public function index(): void {
        Auth::requireRole(ROLE_ADMIN);
        $status=$_GET['status']??''; $type=$_GET['type']??''; $page=max(1,(int)($_GET['page']??1));
        $filters=array_filter(compact('status','type'));
        $total=RegistrationDocument::count($filters); $paging=paginate($total,$page);
        $documents=RegistrationDocument::findAll($filters,$paging['per_page'],$paging['offset']);
        $flash=getFlash(); $pageTitle='Dokumen'; $currentPage='documents';
        require ROOT_PATH.'/views/admin/documents/index.php';
    }
    public function show(string $id): void {
        Auth::requireRole(ROLE_ADMIN);
        $doc=RegistrationDocument::findById($id); if(!$doc) Response::abort(404);
        $pageTitle='Detail Dokumen'; $currentPage='documents';
        require ROOT_PATH.'/views/admin/documents/show.php';
    }
    public function verify(string $id): void {
        Auth::requireRole(ROLE_ADMIN); verifyCsrf();
        RegistrationDocument::verify($id,Auth::user()['id']);
        logActivity(Auth::user()['id'],'VERIFY_DOC','documents',$id,'Verifikasi dokumen');
        flash('success','Dokumen berhasil diverifikasi.');
        Response::redirect('/admin/documents/'.$id);
    }
    public function reject(string $id): void {
        Auth::requireRole(ROLE_ADMIN); verifyCsrf();
        $note=trim($_POST['note']??'');
        if(!$note){ flash('error','Catatan penolakan wajib diisi.'); Response::redirect('/admin/documents/'.$id); }
        RegistrationDocument::reject($id,Auth::user()['id'],$note);
        logActivity(Auth::user()['id'],'REJECT_DOC','documents',$id,'Tolak dokumen');
        flash('success','Dokumen ditolak.');
        Response::redirect('/admin/documents/'.$id);
    }
}
