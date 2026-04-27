<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_pic('venue-bookings');
flash_banner($flash??null);
?>
<div class="page-header">
  <div><h2 class="page-title">Pemesanan Venue</h2><p class="page-subtitle">Ajukan dan pantau pemesanan venue untuk event Anda</p></div>
  <a href="<?=BASE_URL?>/pic/venue-bookings/create" class="btn btn-primary btn-sm"><i data-lucide="plus" class="w-4 h-4"></i> Pesan Venue</a>
</div>

<!-- Status Filter Tabs -->
<div class="flex gap-2 mb-4">
  <?php foreach([''=> 'Semua','PENDING'=>'Menunggu','APPROVED'=>'Disetujui','REJECTED'=>'Ditolak','CANCELLED'=>'Dibatalkan'] as $v=>$l): ?>
  <a href="?status=<?=$v?>" class="btn btn-sm <?=($_GET['status']??'')===$v?'btn-primary':'btn-secondary'?>"><?=$l?></a>
  <?php endforeach; ?>
</div>

<?php if(empty($bookings)): ?>
<div class="card"><div class="empty-state py-16">
  <i data-lucide="calendar-off" class="empty-state-icon"></i><p>Belum ada pemesanan venue</p>
  <a href="<?=BASE_URL?>/pic/venue-bookings/create" class="btn btn-primary btn-sm mt-4"><i data-lucide="plus" class="w-4 h-4"></i> Pesan Venue Pertama</a>
</div></div>
<?php else: ?>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
  <?php foreach($bookings as $bk): $rb=statusBadge($bk['status']); ?>
  <div class="card hover:shadow-md transition-shadow">
    <div class="flex items-start justify-between mb-3">
      <div>
        <h3 class="font-semibold"><?=e($bk['venue_name']??'-')?></h3>
        <?php if($bk['event_name']): ?>
        <p class="text-xs text-slate-400 mt-0.5">Untuk event: <?=e($bk['event_name'])?></p>
        <?php endif; ?>
      </div>
      <span class="badge badge-<?=$rb['color']?>"><?=$rb['label']?></span>
    </div>
    <div class="space-y-1.5 mb-4">
      <div class="flex items-center gap-2 text-xs text-slate-500">
        <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
        <?=formatDate($bk['booking_start'],'d M Y')?> — <?=formatDate($bk['booking_end'],'d M Y')?>
      </div>
      <?php if($bk['final_price']): ?>
      <div class="flex items-center gap-2 text-xs text-emerald-600 font-medium">
        <i data-lucide="tag" class="w-3.5 h-3.5"></i>
        <?=formatRupiah($bk['final_price'])?>
      </div>
      <?php endif; ?>
      <?php if($bk['rejection_reason']): ?>
      <div class="mt-2 p-2 bg-red-50 dark:bg-red-950/40 rounded-lg">
        <p class="text-xs text-red-600">Ditolak: <?=e(truncate($bk['rejection_reason'],80))?></p>
      </div>
      <?php endif; ?>
    </div>
    <div class="flex gap-2 pt-3 border-t border-slate-100 dark:border-slate-700">
      <a href="<?=BASE_URL?>/pic/venue-bookings/<?=$bk['id']?>" class="btn btn-secondary btn-sm flex-1 justify-center">Lihat Detail</a>
      <?php if(in_array($bk['status'],['PENDING','APPROVED'])): ?>
      <form method="POST" action="<?=BASE_URL?>/pic/venue-bookings/<?=$bk['id']?>/cancel" class="inline">
        <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
        <button type="submit" class="btn btn-ghost btn-sm text-red-400" data-confirm="Batalkan pemesanan ini?"><i data-lucide="x" class="w-4 h-4"></i></button>
      </form>
      <?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<?php if($paging['total_pages']>1): ?>
<div class="flex justify-center gap-2 mt-4">
  <?php if($paging['has_prev']): ?><a href="?<?=http_build_query(array_merge($_GET,['page'=>$paging['current']-1]))?>" class="btn btn-secondary btn-sm">← Prev</a><?php endif; ?>
  <span class="btn btn-secondary btn-sm cursor-default"><?=$paging['current']?>/<?=$paging['total_pages']?></span>
  <?php if($paging['has_next']): ?><a href="?<?=http_build_query(array_merge($_GET,['page'=>$paging['current']+1]))?>" class="btn btn-secondary btn-sm">Next →</a><?php endif; ?>
</div>
<?php endif; ?>
<?php endif; ?>

<?php layout_close(); ?>