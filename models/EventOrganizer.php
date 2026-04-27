<?php
class EventOrganizer {
    public static function findById(string $id): ?array {
        return Database::fetch(
            "SELECT eo.*, u.name, u.email, u.status as user_status
             FROM event_organizers eo JOIN users u ON eo.user_id = u.id
             WHERE eo.id = ? AND eo.deleted_at IS NULL", [$id]
        );
    }
    public static function findByUserId(string $userId): ?array {
        return Database::fetch("SELECT * FROM event_organizers WHERE user_id = ? AND deleted_at IS NULL", [$userId]);
    }
    public static function create(array $data): string {
        $data['id'] ??= uuid4();
        $f = implode(', ', array_map(fn($k)=>"`$k`", array_keys($data)));
        $p = implode(', ', array_map(fn($k)=>":$k", array_keys($data)));
        Database::query("INSERT INTO event_organizers ($f) VALUES ($p)", $data);
        return $data['id'];
    }
    public static function update(string $id, array $data): void {
        $s = implode(', ', array_map(fn($k)=>"`$k`=:$k", array_keys($data)));
        $data['id']=$id; Database::query("UPDATE event_organizers SET $s WHERE id=:id", $data);
    }
    public static function softDelete(string $id): void {
        Database::execute("UPDATE event_organizers SET deleted_at=NOW() WHERE id=?",[$id]);
    }
    public static function findAll(array $f=[], int $limit=PER_PAGE, int $offset=0): array {
        $w=['eo.deleted_at IS NULL']; $p=[];
        if(!empty($f['search'])){ $w[]='(eo.organization_name LIKE ? OR u.name LIKE ?)'; $p[]='%'.$f['search'].'%'; $p[]='%'.$f['search'].'%'; }
        $p[]=$limit; $p[]=$offset;
        return Database::fetchAll("SELECT eo.*,u.name,u.email,u.status as user_status FROM event_organizers eo JOIN users u ON eo.user_id=u.id WHERE ".implode(' AND ',$w)." ORDER BY eo.created_at DESC LIMIT ? OFFSET ?", $p);
    }
    public static function count(array $f=[]): int {
        $w=['eo.deleted_at IS NULL']; $p=[];
        if(!empty($f['search'])){ $w[]='eo.organization_name LIKE ?'; $p[]='%'.$f['search'].'%'; }
        $row=Database::fetch("SELECT COUNT(*) as cnt FROM event_organizers eo JOIN users u ON eo.user_id=u.id WHERE ".implode(' AND ',$w),$p);
        return (int)($row['cnt']??0);
    }
    public static function findAllSimple(): array {
        return Database::fetchAll("SELECT eo.*, u.name FROM event_organizers eo JOIN users u ON eo.user_id=u.id WHERE eo.deleted_at IS NULL ORDER BY eo.organization_name");
    }
}
