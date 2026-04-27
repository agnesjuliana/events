<?php
class AdminEventSlotsController {
    public function index(): void {
        Auth::requireRole(ROLE_ADMIN);
        $events=Database::fetchAll("SELECT e.*,(SELECT COUNT(*) FROM event_slots es WHERE es.event_id=e.id AND es.deleted_at IS NULL) as slot_count,(SELECT COUNT(*) FROM event_slots es WHERE es.event_id=e.id AND es.is_booked=1 AND es.deleted_at IS NULL) as booked_count FROM events e WHERE e.deleted_at IS NULL ORDER BY e.event_start DESC");
        $pageTitle='Slot Event'; $currentPage='event-slots';
        require ROOT_PATH.'/views/admin/event_slots/index.php';
    }
    public function byEvent(string $eventId): void {
        Auth::requireRole(ROLE_ADMIN);
        require_once ROOT_PATH.'/models/Event.php';
        require_once ROOT_PATH.'/models/EventSlot.php';
        $event=Event::findById($eventId); if(!$event) Response::abort(404);
        $slots=EventSlot::findByEvent($eventId);
        $flash=getFlash(); $pageTitle="Slot — {$event['name']}"; $currentPage='event-slots';
        require ROOT_PATH.'/views/admin/event_slots/show.php';
    }
}

class AdminArchiveController {
    public function index(): void {
        Auth::requireRole(ROLE_ADMIN);
        $module=$_GET['module']??'events';
        $allowed=['events','tenants','venues','users','event_organizers','event_registrations'];
        if(!in_array($module,$allowed)) $module='events';
        $records=Database::fetchAll("SELECT * FROM `$module` WHERE deleted_at IS NOT NULL ORDER BY deleted_at DESC LIMIT 50");
        $pageTitle='Arsip'; $currentPage='archive';
        require ROOT_PATH.'/views/admin/archive/index.php';
    }
    public function restore(string $module, string $id): void {
        Auth::requireRole(ROLE_ADMIN); verifyCsrf();
        $allowed=['events','tenants','venues','users','event_organizers','event_registrations'];
        if(!in_array($module,$allowed)){ flash('error','Module tidak valid.'); Response::redirect('/admin/archive'); }
        Database::execute("UPDATE `$module` SET deleted_at=NULL WHERE id=?",[$id]);
        logActivity(Auth::user()['id'],'RESTORE','archive',$id,"Restore $module: $id");
        flash('success','Data berhasil dipulihkan.');
        Response::redirect('/admin/archive?module='.$module);
    }
    public function purge(string $module, string $id): void {
        Auth::requireRole(ROLE_ADMIN); verifyCsrf();
        $allowed=['events','tenants','venues','users','event_organizers','event_registrations'];
        if(!in_array($module,$allowed)){ flash('error','Module tidak valid.'); Response::redirect('/admin/archive'); }
        Database::execute("DELETE FROM `$module` WHERE id=? AND deleted_at IS NOT NULL",[$id]);
        logActivity(Auth::user()['id'],'PURGE','archive',$id,"Hapus permanen $module: $id");
        flash('success','Data berhasil dihapus permanen.');
        Response::redirect('/admin/archive?module='.$module);
    }
}

class AdminActivityLogsController {
    public function index(): void {
        Auth::requireRole(ROLE_ADMIN);
        $page=max(1,(int)($_GET['page']??1)); $paging=paginate((int)(Database::fetch("SELECT COUNT(*) as c FROM activity_logs")['c']??0),$page,30);
        $logs=Database::fetchAll("SELECT al.*,u.name as user_name FROM activity_logs al JOIN users u ON al.user_id=u.id ORDER BY al.created_at DESC LIMIT 30 OFFSET {$paging['offset']}");
        $pageTitle='Log Aktivitas'; $currentPage='activity-logs';
        require ROOT_PATH.'/views/admin/activity_logs/index.php';
    }
}

class AdminNotificationsController {
    public function index(): void {
        Auth::requireRole(ROLE_ADMIN);
        $notifs=Notification::findByUser(Auth::user()['id'],50);
        $pageTitle='Notifikasi'; $currentPage='notifications';
        require ROOT_PATH.'/views/shared/notifications.php';
    }
    public function markRead(string $id): void {
        Auth::requireRole(ROLE_ADMIN); verifyCsrf();
        Notification::markRead($id);
        Response::json(['success'=>true]);
    }
    public function markAllRead(): void {
        Auth::requireRole(ROLE_ADMIN); verifyCsrf();
        Notification::markAllRead(Auth::user()['id']);
        flash('success','Semua notifikasi ditandai sudah dibaca.');
        Response::redirect('/admin/notifications');
    }
}

class AdminSettingsController {
    public function index(): void {
        Auth::requireRole(ROLE_ADMIN);
        $settings=Database::fetchAll("SELECT * FROM settings ORDER BY id");
        $pageTitle='Pengaturan'; $currentPage='settings';
        require ROOT_PATH.'/views/admin/settings/index.php';
    }
    public function save(): void {
        Auth::requireRole(ROLE_ADMIN); verifyCsrf();
        foreach($_POST as $key=>$value){
            if($key==='_csrf') continue;
            Database::execute("UPDATE settings SET value=? WHERE `key`=?",[$value,$key]);
        }
        logActivity(Auth::user()['id'],'UPDATE_SETTINGS','settings',null,'Update pengaturan sistem');
        flash('success','Pengaturan berhasil disimpan.');
        Response::redirect('/admin/settings');
    }
}
