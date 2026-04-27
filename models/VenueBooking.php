<?php
class VenueBooking {
    public static function findById(string $id): ?array {
        return Database::fetch(
            "SELECT vb.*, v.name as venue_name, eo.organization_name as organizer_name,
                    e.name as event_name, u.name as approved_by_name
             FROM venue_bookings vb
             LEFT JOIN venues v ON vb.venue_id=v.id
             LEFT JOIN event_organizers eo ON vb.organizer_id=eo.id
             LEFT JOIN events e ON vb.event_id=e.id
             LEFT JOIN users u ON vb.approved_by=u.id
             WHERE vb.id=? AND vb.deleted_at IS NULL", [$id]
        );
    }
    public static function create(array $data): string {
        $data['id']??=uuid4();
        $f=implode(',',array_map(fn($k)=>"`$k`",array_keys($data)));
        $p=implode(',',array_map(fn($k)=>":$k",array_keys($data)));
        Database::query("INSERT INTO venue_bookings ($f) VALUES ($p)",$data);
        return $data['id'];
    }
    public static function update(string $id, array $data): void {
        $s=implode(',',array_map(fn($k)=>"`$k`=:$k",array_keys($data)));
        $data['id']=$id; Database::query("UPDATE venue_bookings SET $s WHERE id=:id",$data);
    }
    public static function approve(string $id, string $by, ?float $price=null): void {
        Database::execute("UPDATE venue_bookings SET status='APPROVED',approved_by=?,approved_at=NOW(),final_price=? WHERE id=?",[$by,$price,$id]);
    }
    public static function reject(string $id, string $by, string $reason): void {
        Database::execute("UPDATE venue_bookings SET status='REJECTED',approved_by=?,approved_at=NOW(),rejection_reason=? WHERE id=?",[$by,$reason,$id]);
    }
    public static function findAll(array $f=[], int $limit=PER_PAGE, int $offset=0): array {
        $w=['vb.deleted_at IS NULL']; $p=[];
        if(!empty($f['status'])){ $w[]='vb.status=?'; $p[]=$f['status']; }
        if(!empty($f['organizer_id'])){ $w[]='vb.organizer_id=?'; $p[]=$f['organizer_id']; }
        if(!empty($f['venue_id'])){ $w[]='vb.venue_id=?'; $p[]=$f['venue_id']; }
        $p[]=$limit; $p[]=$offset;
        return Database::fetchAll(
            "SELECT vb.*,v.name as venue_name,eo.organization_name as organizer_name,e.name as event_name
             FROM venue_bookings vb LEFT JOIN venues v ON vb.venue_id=v.id
             LEFT JOIN event_organizers eo ON vb.organizer_id=eo.id
             LEFT JOIN events e ON vb.event_id=e.id
             WHERE ".implode(' AND ',$w)." ORDER BY vb.requested_at DESC LIMIT ? OFFSET ?",$p);
    }
    public static function count(array $f=[]): int {
        $w=['deleted_at IS NULL']; $p=[];
        if(!empty($f['status'])){ $w[]='status=?'; $p[]=$f['status']; }
        $row=Database::fetch("SELECT COUNT(*) as cnt FROM venue_bookings WHERE ".implode(' AND ',$w),$p);
        return (int)($row['cnt']??0);
    }
}
