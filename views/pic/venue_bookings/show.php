<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_pic('venue-bookings');
flash_banner($flash??null);
$rb=statusBadge($booking['status']);
?>
<div class="mb-5 flex items-center gap-2">
  <a href="<?=BASE_URL?>/pic/venue-bookings" class="text-sm text-slate-400 hover:text-emerald-500 flex items-center gap-1"><i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  <div class="space-y-4">
    <!-- Status Card -->
    <div class="card">
      <div class="flex items-center justify-between mb-4">
        <h3 class="font-semibold text-sm">Status Pemesanan</h3>
        <span class="badge badge-<?=$rb['color']?>"><?=$rb['label']?></span>
      </div>

      <?php if($booking['rejection_reason']): ?>
      <div class="p-3 bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-800 rounded-xl mb-3">
        <p class="text-xs font-medium text-red-700 mb-1">Alasan Penolakan:</p>
        <p class="text-xs text-red-600"><?=e($booking['rejection_reason'])?></p>
      </div>
      <?php endif; ?>

      <?php if(in_array($booking['status'],['PENDING','APPROVED'])): ?>
      <form method="POST" action="<?=BASE_URL?>/pic/venue-bookings/<?=$booking['id']?>/cancel">
        <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
        <button type="submit" class="w-full btn btn-ghost btn-sm text-red-400 justify-center" data-confirm="Batalkan pemesanan ini?">
          <i data-lucide="x-circle" class="w-4 h-4"></i> Batalkan Pemesanan
        </button>
      </form>
      <?php endif; ?>
    </div>

    <!-- Info -->
    <div class="card space-y-3">
      <h3 class="font-semibold text-sm border-b border-slate-100 dark:border-slate-700 pb-2">Detail Pemesanan</h3>
      <?php $info=[
        ['icon'=>'building-2','label'=>'Venue','val'=>$booking['venue_name']??'-'],
        ['icon'=>'calendar','label'=>'Mulai','val'=>formatDate($booking['booking_start'],'d M Y H:i')],
        ['icon'=>'calendar-x','label'=>'Selesai','val'=>formatDate($booking['booking_end'],'d M Y H:i')],
        ['icon'=>'calendar-check','label'=>'Tgl Diajukan','val'=>formatDate($booking['requested_at'],'d M Y H:i')],
      ];
      if($booking['event_name']) $info[]=['icon'=>'calendar-days','label'=>'Event','val'=>$booking['event_name']];
      if($booking['final_price']>0) $info[]=['icon'=>'tag','label'=>'Harga Final','val'=>formatRupiah($booking['final_price'])];
      if($booking['approved_by_name']) $info[]=['icon'=>'user-check','label'=>'Diproses oleh','val'=>$booking['approved_by_name']];
      foreach($info as $d): ?>
      <div class="flex items-start gap-2.5">
        <i data-lucide="<?=$d['icon']?>" class="w-4 h-4 text-slate-400 mt-0.5 flex-shrink-0"></i>
        <div><p class="text-[11px] text-slate-400"><?=$d['label']?></p><p class="text-sm font-medium"><?=e($d['val'])?></p></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Notes + Venue Preview -->
  <div class="lg:col-span-2 space-y-4">
    <?php if($booking['notes']): ?>
    <div class="card">
      <h3 class="font-semibold mb-2">Catatan Anda</h3>
      <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed"><?=nl2br(e($booking['notes']))?></p>
    </div>
    <?php endif; ?>

    <!-- Venue info -->
    <?php if($venue): ?>
    <div class="card">
      <h3 class="font-semibold mb-3">Informasi Venue</h3>
      <?php if($venue['image_url']): ?>
      <img src="<?=e($venue['image_url'])?>" class="w-full h-36 object-cover rounded-xl mb-3" alt="">
      <?php endif; ?>
      <div class="grid grid-cols-2 gap-3 text-sm">
        <div><p class="text-xs text-slate-400">Kapasitas</p><p class="font-medium"><?=number_format($venue['capacity'])?> orang</p></div>
        <div><p class="text-xs text-slate-400">Status Venue</p><p class="font-medium"><?=e($venue['status'])?></p></div>
        <div class="col-span-2"><p class="text-xs text-slate-400">Alamat</p><p class="font-medium"><?=e($venue['address']??'-')?></p></div>
        <?php if($venue['facilities']): ?>
        <div class="col-span-2"><p class="text-xs text-slate-400">Fasilitas</p><p class="font-medium"><?=e($venue['facilities'])?></p></div>
        <?php endif; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php layout_close(); ?>