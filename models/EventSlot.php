<?php
class EventSlot {
    public static function findById(string $id): ?array {
        return Database::fetch("SELECT es.*,e.name as event_name FROM event_slots es LEFT JOIN events e ON es.event_id=e.id WHERE es.id=? AND es.deleted_at IS NULL",[$id]);
    }
    public static function create(array $data): string {
        $data['id']??=uuid4();
        $f=implode(',',array_map(fn($k)=>"`$k`",array_keys($data)));
        $p=implode(',',array_map(fn($k)=>":$k",array_keys($data)));
        Database::query("INSERT INTO event_slots ($f) VALUES ($p)",$data);
        return $data['id'];
    }
    public static function update(string $id, array $data): void {
        $s=implode(',',array_map(fn($k)=>"`$k`=:$k",array_keys($data)));
        $data['id']=$id; Database::query("UPDATE event_slots SET $s WHERE id=:id",$data);
    }
    public static function softDelete(string $id): void {
        Database::execute("UPDATE event_slots SET deleted_at=NOW() WHERE id=?",[$id]);
    }
    public static function findByEvent(string $eventId): array {
        return Database::fetchAll("SELECT * FROM event_slots WHERE event_id=? AND deleted_at IS NULL ORDER BY slot_number",[$eventId]);
    }
    public static function findAvailableByEvent(string $eventId): array {
        return Database::fetchAll("SELECT * FROM event_slots WHERE event_id=? AND is_booked=0 AND deleted_at IS NULL ORDER BY slot_number",[$eventId]);
    }
    public static function markBooked(string $id, bool $booked=true): void {
        Database::execute("UPDATE event_slots SET is_booked=? WHERE id=?",[$booked?1:0,$id]);
    }
    public static function bulkCreate(string $eventId, int $count, float $price=0): void {
        for($i=1;$i<=$count;$i++){
            self::create(['event_id'=>$eventId,'slot_number'=>$i,'price'=>$price,'is_booked'=>0]);
        }
    }
    public static function bulkCreateMultipleTypes(string $eventId, array $typesArray): int {
        $totalCreated = 0;
        $maxSlotNumber = (int)(Database::fetch("SELECT MAX(slot_number) as m FROM event_slots WHERE event_id=? AND deleted_at IS NULL", [$eventId])['m'] ?? 0);
        foreach ($typesArray as $type) {
            $prefix = trim($type['prefix'] ?? '');
            $qty = (int)($type['qty'] ?? 0);
            $width = (float)($type['width'] ?? 0);
            $long = (float)($type['long'] ?? 0);
            $price = (float)($type['price'] ?? 0);
            if ($qty <= 0) continue;
            for ($i = 1; $i <= $qty; $i++) {
                $maxSlotNumber++;
                $label = $prefix ? "{$prefix}-{$i}" : "{$maxSlotNumber}";
                self::create([
                    'event_id' => $eventId,
                    'slot_number' => $maxSlotNumber,
                    'slot_label' => $label,
                    'slot_width' => $width > 0 ? $width : null,
                    'slot_long' => $long > 0 ? $long : null,
                    'price' => $price,
                    'is_booked' => 0
                ]);
                $totalCreated++;
            }
        }
        return $totalCreated;
    }
}
