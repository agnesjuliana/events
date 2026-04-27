<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_pic('slot-assignments');
flash_banner($flash??null);
?>
<div class="page-header">
  <div><h2 class="page-title">Penugasan Slot</h2><p class="page-subtitle">Tetapkan slot untuk tenant yang telah disetujui</p></div>
</div>

<!-- Filter by event -->
<div class="card mb-4 p-4">
  <form method="GET" class="flex flex-wrap gap-3 items-end">
    <div>
      <label class="form-label text-xs">Filter Event</label>
      <select name="event_id" class="form-select text-sm py-1.5">
        <option value="">Semua Event</option>
        <?php foreach($myEvents as $ev): ?>
        <option value="<?=$ev['id']?>" <?=($_GET['event_id']??'')===$ev['id']?'selected':''?>><?=e(truncate($ev['name'],40))?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <button type="submit" class="btn btn-primary btn-sm">Filter</button>
    <a href="<?=BASE_URL?>/pic/slot-assignments" class="btn btn-secondary btn-sm">Reset</a>
  </form>
</div>

<?php if(empty($approvedRegs)): ?>
<div class="card"><div class="empty-state py-16">
  <i data-lucide="grid" class="empty-state-icon"></i>
  <p class="font-medium">Tidak ada tenant yang perlu ditetapkan slot</p>
  <p class="text-xs text-slate-400 mt-1">Tenant harus disetujui pendaftarannya terlebih dahulu</p>
</div></div>
<?php else: ?>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
  <?php foreach($approvedRegs as $r):
    $hasSlots=!empty(array_filter($allSlots??[],fn($s)=>$s['event_registration_id']===$r['id']));
  ?>
  <div class="card hover:shadow-md transition-shadow">
    <div class="flex items-start gap-3 mb-3">
      <div class="w-10 h-10 rounded-full bg-orange-100 dark:bg-orange-900/40 text-orange-600 font-bold flex items-center justify-center flex-shrink-0 text-sm">
        <?=strtoupper(substr($r['organization_name'],0,1))?>
      </div>
      <div class="flex-1 min-w-0">
        <p class="font-semibold text-sm"><?=e($r['organization_name'])?></p>
        <p class="text-xs text-slate-400 truncate"><?=e($r['event_name']??'-')?></p>
        <p class="text-xs text-slate-400"><?=formatDate($r['registered_at'])?></p>
      </div>
      <?php if($hasSlots): ?>
      <span class="badge badge-emerald flex-shrink-0">Slot OK</span>
      <?php else: ?>
      <span class="badge badge-yellow flex-shrink-0">Belum</span>
      <?php endif; ?>
    </div>
    <a href="<?=BASE_URL?>/pic/slot-assignments/<?=$r['id']?>" class="w-full btn btn-primary btn-sm justify-center">
      <i data-lucide="<?=$hasSlots?'edit-2':'plus'?>" class="w-4 h-4"></i>
      <?=$hasSlots?'Ubah Slot':'Tetapkan Slot'?>
    </a>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<?php layout_close(); ?>