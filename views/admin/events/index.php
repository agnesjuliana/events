<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_admin('events');
flash_banner($flash??null);
?>
<div class="page-header">
  <div><h2 class="page-title">Event</h2><p class="page-subtitle">Kelola semua event dari seluruh organizer</p></div>
</div>

<!-- Stats Row -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
<?php
$evStats=[
  ['label'=>'Total Event','q'=>"SELECT COUNT(*) FROM events WHERE deleted_at IS NULL",'icon'=>'calendar','color'=>'indigo'],
  ['label'=>'Menunggu Persetujuan','q'=>"SELECT COUNT(*) FROM events WHERE status='PENDING_APPROVAL' AND deleted_at IS NULL",'icon'=>'clock','color'=>'yellow'],
  ['label'=>'Disetujui','q'=>"SELECT COUNT(*) FROM events WHERE status='APPROVED' AND deleted_at IS NULL",'icon'=>'check-circle','color'=>'green'],
  ['label'=>'Sedang Berlangsung','q'=>"SELECT COUNT(*) FROM events WHERE status='ONGOING' AND deleted_at IS NULL",'icon'=>'zap','color'=>'purple'],
];
foreach($evStats as $s):
  $n=(int)(Database::fetch("SELECT COUNT(*) as c FROM events WHERE ".ltrim(explode('FROM events WHERE',$s['q'])[1]??'1=1'))['c']??0);
?>
<div class="stat-card">
  <div class="stat-icon bg-<?=$s['color']?>-100 dark:bg-<?=$s['color']?>-900/30">
    <i data-lucide="<?=$s['icon']?>" class="w-5 h-5 text-<?=$s['color']?>-600 dark:text-<?=$s['color']?>-400"></i>
  </div>
  <div>
    <p class="text-xs text-slate-500 font-medium"><?=$s['label']?></p>
    <p class="text-2xl font-bold text-slate-800 dark:text-slate-100"><?=$n?></p>
  </div>
</div>
<?php endforeach; ?>
</div>

<!-- Filters -->
<div class="card mb-4 p-4">
  <form method="GET" class="flex flex-wrap gap-3 items-end">
    <div class="flex-1 min-w-40">
      <label class="form-label text-xs">Cari Event</label>
      <div class="relative"><div class="absolute inset-y-0 left-3 flex items-center pointer-events-none"><i data-lucide="search" class="w-3.5 h-3.5 text-slate-400"></i></div>
      <input type="text" name="search" value="<?=e($_GET['search']??'')?>" placeholder="Nama event atau organizer..." class="form-input pl-8 text-sm py-1.5"></div>
    </div>
    <div>
      <label class="form-label text-xs">Status</label>
      <select name="status" class="form-select text-sm py-1.5">
        <option value="">Semua</option>
        <?php foreach(['DRAFT'=>'Draft','PENDING_APPROVAL'=>'Menunggu','APPROVED'=>'Disetujui','REJECTED'=>'Ditolak','ONGOING'=>'Berlangsung','COMPLETED'=>'Selesai','CANCELLED'=>'Dibatalkan'] as $v=>$l): ?>
        <option value="<?=$v?>" <?=($_GET['status']??'')===$v?'selected':''?>><?=$l?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <button type="submit" class="btn btn-primary btn-sm"><i data-lucide="filter" class="w-4 h-4"></i> Filter</button>
    <a href="<?=BASE_URL?>/admin/events" class="btn btn-secondary btn-sm">Reset</a>
  </form>
</div>

<!-- Table -->
<div class="card p-0 overflow-hidden">
  <?php if(empty($events)): ?>
  <div class="empty-state py-16"><i data-lucide="calendar-x" class="empty-state-icon"></i><p>Tidak ada event ditemukan</p></div>
  <?php else: ?>
  <div class="overflow-x-auto">
    <table class="data-table">
      <thead>
        <tr>
          <th>#</th><th>Nama Event</th><th>Organizer</th><th>Tanggal</th>
          <th>Venue</th><th>Slot</th><th>Status</th><th>Aksi</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach($events as $i=>$ev):
        $sc=Event::countSlots($ev['id']);
        $b=statusBadge($ev['status']);
      ?>
      <tr>
        <td class="text-slate-400 text-xs"><?=$paging['offset']+$i+1?></td>
        <td>
          <a href="<?=BASE_URL?>/admin/events/<?=$ev['id']?>" class="font-medium text-indigo-600 dark:text-indigo-400 hover:underline">
            <?=e(truncate($ev['name'],40))?>
          </a>
          <p class="text-xs text-slate-400 mt-0.5"><?=e(($ev['venue_type']??'')==='EXTERNAL'?'Venue Eksternal':'Venue Internal')?></p>
        </td>
        <td class="text-sm text-slate-500"><?=e($ev['organizer_name']??'-')?></td>
        <td class="text-xs text-slate-500 whitespace-nowrap">
          <p><?=formatDate($ev['event_start'])?></p>
          <p class="text-slate-400">s/d <?=formatDate($ev['event_end'])?></p>
        </td>
        <td class="text-sm text-slate-500 max-w-32 truncate"><?=e($ev['venue_name']??$ev['external_venue_name']??'-')?></td>
        <td>
          <div class="flex items-center gap-1.5">
            <div class="text-xs font-medium"><?=$sc['booked']?>/<?=$sc['total']?></div>
            <?php if($sc['total']>0): $pct=round($sc['booked']/$sc['total']*100); ?>
            <div class="w-12 h-1.5 bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden">
              <div class="h-full bg-indigo-500 rounded-full" style="width:<?=$pct?>%"></div>
            </div>
            <?php endif; ?>
          </div>
        </td>
        <td><span class="badge badge-<?=$b['color']?>"><?=$b['label']?></span></td>
        <td>
          <div class="flex gap-1">
            <a href="<?=BASE_URL?>/admin/events/<?=$ev['id']?>" class="btn btn-ghost btn-sm btn-icon" title="Detail">
              <i data-lucide="eye" class="w-3.5 h-3.5"></i>
            </a>
            <?php if($ev['status']==='PENDING_APPROVAL'): ?>
            <form method="POST" action="<?=BASE_URL?>/admin/events/<?=$ev['id']?>/approve" class="inline">
              <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
              <button type="submit" class="btn btn-ghost btn-sm btn-icon text-green-500" title="Setujui" data-confirm="Setujui event <?=e($ev['name'])?>?">
                <i data-lucide="check" class="w-3.5 h-3.5"></i>
              </button>
            </form>
            <button onclick="openModal('reject-<?=$ev['id']?>')" class="btn btn-ghost btn-sm btn-icon text-red-500" title="Tolak">
              <i data-lucide="x" class="w-3.5 h-3.5"></i>
            </button>
            <?php reject_modal('reject-'.$ev['id'],BASE_URL.'/admin/events/'.$ev['id'].'/reject'); ?>
            <?php endif; ?>
            <form method="POST" action="<?=BASE_URL?>/admin/events/<?=$ev['id']?>/delete" class="inline">
              <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
              <button type="submit" class="btn btn-ghost btn-sm btn-icon text-red-400" title="Hapus" data-confirm="Hapus event <?=e($ev['name'])?>?">
                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
              </button>
            </form>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php if($paging['total_pages']>1): ?>
  <div class="flex items-center justify-between px-4 py-3 border-t border-slate-100 dark:border-slate-700">
    <p class="text-xs text-slate-500"><?=$paging['offset']+1?>–<?=min($paging['offset']+$paging['per_page'],$paging['total'])?> dari <?=$paging['total']?> event</p>
    <div class="flex gap-1">
      <?php if($paging['has_prev']): ?><a href="?<?=http_build_query(array_merge($_GET,['page'=>$paging['current']-1]))?>" class="btn btn-secondary btn-sm">← Prev</a><?php endif; ?>
      <span class="btn btn-secondary btn-sm cursor-default"><?=$paging['current']?>/<?=$paging['total_pages']?></span>
      <?php if($paging['has_next']): ?><a href="?<?=http_build_query(array_merge($_GET,['page'=>$paging['current']+1]))?>" class="btn btn-secondary btn-sm">Next →</a><?php endif; ?>
    </div>
  </div>
  <?php endif; ?>
  <?php endif; ?>
</div>

<?php layout_close(); ?>