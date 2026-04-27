<?php
class Notification {
    public static function create(string $userId, string $title, string $message, string $type='INFO', ?string $module=null, ?string $relatedId=null, ?string $actionUrl=null): void {
        Database::query("INSERT INTO notifications (id,user_id,title,message,type,related_module,related_id,action_url) VALUES (?,?,?,?,?,?,?,?)",[uuid4(),$userId,$title,$message,$type,$module,$relatedId,$actionUrl]);
    }
    public static function findByUser(string $userId, int $limit=20): array {
        return Database::fetchAll("SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC LIMIT ?",[$userId,$limit]);
    }
    public static function unreadCount(string $userId): int {
        $row=Database::fetch("SELECT COUNT(*) as cnt FROM notifications WHERE user_id=? AND is_read=0",[$userId]);
        return (int)($row['cnt']??0);
    }
    public static function markRead(string $id): void {
        Database::execute("UPDATE notifications SET is_read=1 WHERE id=?",[$id]);
    }
    public static function markAllRead(string $userId): void {
        Database::execute("UPDATE notifications SET is_read=1 WHERE user_id=?",[$userId]);
    }
}
