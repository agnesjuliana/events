<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_tenant('events');
flash_banner($flash??null);
?>
<div class="page-header">
  <div><h2 class="page-title">Event Tersedia</h2><p class="page-subtitle">Temukan event yang sesuai dan daftarkan usaha Anda</p></div>
</div>

<!-- Search -->
<div class="card mb-5 p-4">
  <form method="GET" class="flex gap-3 items-end">
    <div class="flex-1">
      <label class="form-label text-xs">Cari Event</label>
      <div class="relative">
        <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none"><i data-lucide="search" class="w-4 h-4 text-slate-400"></i></div>
        <input type="text" name="search" value="<?=e($_GET['search']??'')?>" placeholder="Cari nama event atau organizer..." class="form-input pl-10 py-2.5">
      </div>
    </div>
    <button type="submit" class="btn btn-primary py-2.5 px-5"><i data-lucide="search" class="w-4 h-4"></i> Cari</button>
    <?php if($_GET['search']??''): ?><a href="<?=BASE_URL?>/tenant/events" class="btn btn-secondary py-2.5">Reset</a><?php endif; ?>
  </form>
</div>

<!-- Events Grid -->
<?php if(empty($events)): ?>
<div class="card"><div class="empty-state py-16">
  <i data-lucide="calendar-x" class="empty-state-icon"></i>
  <p class="font-medium">Tidak ada event tersedia saat ini</p>
  <p class="text-xs text-slate-400 mt-1">Cek kembali nanti untuk event baru dari Disporapar</p>
</div></div>
<?php else: ?>

<?php if($paging['total']>0): ?>
<p class="text-sm text-slate-400 mb-4">Menampilkan <?=$paging['total']?> event tersedia</p>
<?php endif; ?>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
  <?php foreach($events as $ev):
    $sc=Event::countSlots($ev['id']);
    $availSlots=$sc['total']-$sc['booked'];
    $deadline=$ev['registration_deadline']?strtotime($ev['registration_deadline']):null;
    $deadlineStatus=$deadline?($deadline<time()?'CLOSED':($deadline<time()+86400*3?'SOON':'OPEN')):'OPEN';
  ?>
  <div class="card group hover:shadow-lg hover:-translate-y-1 transition-all duration-200 flex flex-col">
    <!-- Banner -->
    <div class="relative h-36 -mx-6 -mt-6 mb-4 bg-gradient-to-br from-indigo-100 to-purple-100 dark:from-indigo-950/50 dark:to-purple-950/50 overflow-hidden rounded-t-2xl">
      <?php if($ev['banner_url']): ?>
      <img src="<?=e($ev['banner_url'])?>" alt="Banner" class="w-full h-full object-cover">
      <?php else: ?>
      <div class="w-full h-full flex items-center justify-center">
        <i data-lucide="calendar" class="w-10 h-10 text-indigo-200 dark:text-indigo-800"></i>
      </div>
      <?php endif; ?>
      <?php if($deadlineStatus==='SOON'): ?>
      <div class="absolute top-2 right-2 badge badge-yellow shadow">Deadline Segera!</div>
      <?php elseif($deadlineStatus==='CLOSED'): ?>
      <div class="absolute top-2 right-2 badge badge-red shadow">Pendaftaran Ditutup</div>
      <?php endif; ?>
    </div>

    <div class="flex-1 flex flex-col">
      <h3 class="font-semibold text-slate-800 dark:text-slate-100 mb-1 line-clamp-2"><?=e($ev['name'])?></h3>
      <p class="text-xs text-slate-400 mb-3"><?=e($ev['organizer_name']??'Disporapar')?></p>

      <div class="space-y-1.5 mb-4">
        <div class="flex items-center gap-2 text-xs text-slate-500">
          <i data-lucide="calendar" class="w-3.5 h-3.5 flex-shrink-0"></i>
          <?=formatDate($ev['event_start'],'d M Y')?> — <?=formatDate($ev['event_end'],'d M Y')?>
        </div>
        <div class="flex items-center gap-2 text-xs text-slate-500">
          <i data-lucide="map-pin" class="w-3.5 h-3.5 flex-shrink-0"></i>
          <?=e($ev['venue_name']??$ev['external_venue_name']??'Venue TBD')?>
        </div>
        <?php if($ev['registration_deadline']): ?>
        <div class="flex items-center gap-2 text-xs <?=$deadlineStatus==='SOON'?'text-amber-500 font-medium':'text-slate-500'?>">
          <i data-lucide="clock" class="w-3.5 h-3.5 flex-shrink-0"></i>
          Deadline: <?=formatDate($ev['registration_deadline'],'d M Y H:i')?>
        </div>
        <?php endif; ?>
      </div>

      <!-- Slot availability -->
      <?php if($sc['total']>0): $pct=round($sc['booked']/$sc['total']*100); ?>
      <div class="mb-4">
        <div class="flex justify-between text-[11px] text-slate-400 mb-1">
          <span><?=$availSlots?> slot tersedia dari <?=$sc['total']?></span>
          <span><?=$pct?>% terisi</span>
        </div>
        <div class="w-full h-1.5 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
          <div class="h-full rounded-full <?=$pct>=80?'bg-red-500':($pct>=50?'bg-amber-500':'bg-emerald-500')?>" style="width:<?=$pct?>%"></div>
        </div>
      </div>
      <?php endif; ?>

      <div class="mt-auto">
        <a href="<?=BASE_URL?>/tenant/events/<?=$ev['id']?>" class="w-full btn btn-secondary btn-sm justify-center">
          Lihat Detail
        </a>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Pagination -->
<?php if($paging['total_pages']>1): ?>
<div class="flex items-center justify-center gap-2 mt-6">
  <?php if($paging['has_prev']): ?><a href="?<?=http_build_query(array_merge($_GET,['page'=>$paging['current']-1]))?>" class="btn btn-secondary">← Prev</a><?php endif; ?>
  <span class="text-sm text-slate-400">Halaman <?=$paging['current']?> / <?=$paging['total_pages']?></span>
  <?php if($paging['has_next']): ?><a href="?<?=http_build_query(array_merge($_GET,['page'=>$paging['current']+1]))?>" class="btn btn-secondary">Next →</a><?php endif; ?>
</div>
<?php endif; ?>
<?php endif; ?>

<?php layout_close(); ?>