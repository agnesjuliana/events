<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_admin('attendance');
flash_banner($flash??null);
?>
<div class="page-header">
  <div><h2 class="page-title">Absensi Event</h2><p class="page-subtitle">Pilih event untuk mengelola absensi peserta</p></div>
</div>

<?php if(empty($events)): ?>
<div class="card"><div class="empty-state py-16"><i data-lucide="scan-line" class="empty-state-icon"></i><p>Belum ada event berlangsung untuk absensi</p></div></div>
<?php else: ?>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
  <?php foreach($events as $ev):
    $rate=(int)(Database::fetch("SELECT ROUND(SUM(CASE WHEN attendance_status='PRESENT' THEN 1 ELSE 0 END)*100/NULLIF(COUNT(*),0)) as r FROM registration_attendances ra JOIN event_registrations er ON ra.event_registration_id=er.id WHERE er.event_id=?",[$ev['id']])['r']??0);
    $totalReg=(int)(Database::fetch("SELECT COUNT(*) as c FROM event_registrations WHERE event_id=? AND registration_status='APPROVED' AND deleted_at IS NULL",[$ev['id']])['c']??0);
    $checkedIn=(int)(Database::fetch("SELECT COUNT(*) as c FROM registration_attendances ra JOIN event_registrations er ON ra.event_registration_id=er.id WHERE er.event_id=?",[$ev['id']])['c']??0);
  ?>
  <a href="<?=BASE_URL?>/admin/attendance/<?=$ev['id']?>"
     class="card hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
    <div class="flex items-start gap-3 mb-3">
      <div class="w-10 h-10 rounded-xl bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center flex-shrink-0">
        <i data-lucide="calendar" class="w-5 h-5 text-blue-600 dark:text-blue-400"></i>
      </div>
      <div class="flex-1 min-w-0">
        <p class="font-medium text-sm truncate"><?=e($ev['name'])?></p>
        <p class="text-xs text-slate-400"><?=formatDate($ev['event_start'])?></p>
      </div>
    </div>
    <div class="flex items-center justify-between mb-2">
      <span class="text-xs text-slate-400"><?=$checkedIn?>/<?=$totalReg?> check-in</span>
      <span class="text-xs font-medium <?=$rate>=70?'text-green-600':'text-amber-500'?>"><?=$rate?>%</span>
    </div>
    <div class="w-full h-2 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
      <div class="h-full rounded-full <?=$rate>=70?'bg-green-500':'bg-amber-500'?>" style="width:<?=$rate?>%"></div>
    </div>
    <p class="text-xs text-indigo-500 mt-3 flex items-center gap-1">Kelola Absensi <i data-lucide="arrow-right" class="w-3 h-3"></i></p>
  </a>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<?php layout_close(); ?>