<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_pic('attendance');
flash_banner($flash??null);
?>
<div class="page-header">
  <div><h2 class="page-title">Absensi</h2><p class="page-subtitle">Pilih event untuk mengelola kehadiran peserta</p></div>
</div>

<?php if(empty($myApprovedEvents)): ?>
<div class="card"><div class="empty-state py-16">
  <i data-lucide="scan-line" class="empty-state-icon"></i>
  <p class="font-medium">Belum ada event aktif untuk absensi</p>
  <p class="text-xs text-slate-400 mt-1">Event harus berstatus Disetujui atau Berlangsung</p>
</div></div>
<?php else: ?>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
  <?php foreach($myApprovedEvents as $ev):
    $totalReg=(int)(Database::fetch("SELECT COUNT(*) as c FROM event_registrations WHERE event_id=? AND registration_status='APPROVED' AND deleted_at IS NULL",[$ev['id']])['c']??0);
    $checkedIn=(int)(Database::fetch("SELECT COUNT(*) as c FROM registration_attendances ra JOIN event_registrations er ON ra.event_registration_id=er.id WHERE er.event_id=?",[$ev['id']])['c']??0);
    $rate=$totalReg>0?round($checkedIn/$totalReg*100):0;
  ?>
  <a href="<?=BASE_URL?>/pic/attendance/<?=$ev['id']?>" class="card hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
    <div class="flex items-start gap-3 mb-4">
      <div class="w-10 h-10 rounded-xl bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center flex-shrink-0">
        <i data-lucide="scan-line" class="w-5 h-5 text-emerald-600"></i>
      </div>
      <div class="flex-1 min-w-0">
        <p class="font-semibold text-sm truncate"><?=e($ev['name'])?></p>
        <p class="text-xs text-slate-400"><?=formatDate($ev['event_start'],'d M Y')?></p>
      </div>
    </div>
    <div class="flex items-center justify-between mb-1.5">
      <span class="text-xs text-slate-400"><?=$checkedIn?>/<?=$totalReg?> check-in</span>
      <span class="text-xs font-bold <?=$rate>=70?'text-emerald-600':'text-amber-500'?>"><?=$rate?>%</span>
    </div>
    <div class="w-full h-2 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
      <div class="h-full rounded-full <?=$rate>=70?'bg-emerald-500':'bg-amber-400'?>" style="width:<?=$rate?>%"></div>
    </div>
    <p class="text-xs text-emerald-500 mt-3 flex items-center gap-1">Kelola Absensi <i data-lucide="arrow-right" class="w-3 h-3"></i></p>
  </a>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<?php layout_close(); ?>