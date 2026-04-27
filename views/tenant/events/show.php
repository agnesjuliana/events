<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_tenant('events');
flash_banner($flash??null);
$sc=$slotCounts??['total'=>0,'booked'=>0];
$availSlots=$sc['total']-$sc['booked'];
$deadline=$event['registration_deadline']?strtotime($event['registration_deadline']):null;
$deadlinePassed=$deadline && $deadline<time();
$canRegister=$tenant && $tenant['registration_status']===TENANT_APPROVED && !$alreadyRegistered && !$deadlinePassed;
?>

<!-- Hero Banner -->
<div class="relative rounded-2xl overflow-hidden mb-6 bg-gradient-to-br from-indigo-600 to-purple-700 h-52">
  <?php if($event['banner_url']): ?>
  <img src="<?=e($event['banner_url'])?>" class="absolute inset-0 w-full h-full object-cover opacity-60" alt="">
  <?php endif; ?>
  <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
  <div class="absolute bottom-5 left-6 right-6">
    <div class="flex items-end justify-between gap-4">
      <div>
        <h1 class="text-white font-bold text-2xl leading-tight drop-shadow"><?=e($event['name'])?></h1>
        <p class="text-white/70 text-sm mt-1"><?=e($event['organizer_name']??'Disporapar')?></p>
      </div>
      <div class="flex-shrink-0">
        <?php if($alreadyRegistered): ?>
        <span class="badge badge-green shadow-lg text-sm px-3 py-1.5">✓ Sudah Terdaftar</span>
        <?php elseif($deadlinePassed): ?>
        <span class="badge badge-red shadow-lg text-sm px-3 py-1.5">Pendaftaran Ditutup</span>
        <?php else: ?>
        <span class="badge badge-green shadow-lg text-sm px-3 py-1.5">Buka Pendaftaran</span>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

  <!-- Left: Action + Info -->
  <div class="space-y-4">

    <!-- CTA / Status -->
    <div class="card">
      <?php if($alreadyRegistered): ?>
      <div class="text-center py-3">
        <div class="w-12 h-12 rounded-full bg-green-100 dark:bg-green-900/30 flex items-center justify-center text-green-600 mx-auto mb-2">
          <i data-lucide="check-circle" class="w-6 h-6"></i>
        </div>
        <p class="font-medium text-green-700 dark:text-green-300">Sudah Terdaftar</p>
        <p class="text-xs text-slate-400 mt-1">Anda telah mendaftar ke event ini</p>
        <a href="<?=BASE_URL?>/tenant/registrations" class="btn btn-secondary btn-sm w-full justify-center mt-3">Lihat Pendaftaran →</a>
      </div>
      <?php elseif(!$tenant||$tenant['registration_status']!==TENANT_APPROVED): ?>
      <div class="text-center py-3">
        <div class="w-12 h-12 rounded-full bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center text-amber-600 mx-auto mb-2">
          <i data-lucide="lock" class="w-6 h-6"></i>
        </div>
        <p class="font-medium text-amber-700 dark:text-amber-300 text-sm">Akun Belum Terverifikasi</p>
        <p class="text-xs text-slate-400 mt-1">Akun Anda harus diverifikasi Admin sebelum dapat mendaftar</p>
      </div>
      <?php elseif($deadlinePassed): ?>
      <div class="text-center py-3">
        <div class="w-12 h-12 rounded-full bg-red-100 dark:bg-red-900/30 flex items-center justify-center text-red-500 mx-auto mb-2">
          <i data-lucide="calendar-x" class="w-6 h-6"></i>
        </div>
        <p class="font-medium text-red-700 dark:text-red-300 text-sm">Pendaftaran Ditutup</p>
        <p class="text-xs text-slate-400 mt-1">Batas waktu pendaftaran sudah lewat</p>
      </div>
      <?php else: ?>
      <?php if($availSlots<=0): ?>
      <div class="text-center py-3">
        <div class="w-12 h-12 rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-slate-400 mx-auto mb-2"><i data-lucide="grid" class="w-6 h-6"></i></div>
        <p class="font-medium text-slate-600 dark:text-slate-300 text-sm">Slot Penuh</p>
        <p class="text-xs text-slate-400 mt-1">Semua slot telah terisi</p>
      </div>
      <?php else: ?>
      <a href="<?=BASE_URL?>/tenant/registrations/create/<?=$event['id']?>" class="w-full btn btn-primary justify-center text-base py-3">
        <i data-lucide="clipboard-list" class="w-5 h-5"></i> Daftar Sekarang
      </a>
      <p class="text-xs text-center text-slate-400 mt-2"><?=$availSlots?> slot masih tersedia</p>
      <?php endif; ?>
      <?php endif; ?>
    </div>

    <!-- Info Card -->
    <div class="card space-y-3">
      <h3 class="font-semibold text-sm pb-2 border-b border-slate-100 dark:border-slate-700">Detail Event</h3>
      <?php $info=[
        ['icon'=>'calendar','label'=>'Tanggal Mulai','val'=>formatDate($event['event_start'],'d M Y, H:i')],
        ['icon'=>'calendar-x','label'=>'Tanggal Selesai','val'=>formatDate($event['event_end'],'d M Y, H:i')],
        ['icon'=>'clock','label'=>'Deadline Daftar','val'=>$event['registration_deadline']?formatDate($event['registration_deadline'],'d M Y, H:i'):'Tidak dibatasi'],
        ['icon'=>'map-pin','label'=>'Lokasi','val'=>$event['venue_name']??$event['external_venue_name']??'TBD'],
        ['icon'=>'users','label'=>'Kapasitas','val'=>number_format($event['capacity']??0).' orang'],
        ['icon'=>'grid','label'=>'Slot Tersedia','val'=>$availSlots.' dari '.$sc['total']],
      ];
      foreach($info as $d): ?>
      <div class="flex items-start gap-2.5">
        <i data-lucide="<?=$d['icon']?>" class="w-4 h-4 text-slate-400 mt-0.5 flex-shrink-0"></i>
        <div><p class="text-[11px] text-slate-400"><?=$d['label']?></p><p class="text-sm font-medium"><?=e($d['val'])?></p></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Right: Description + Slot Availability -->
  <div class="lg:col-span-2 space-y-5">

    <!-- Description -->
    <?php if($event['description']): ?>
    <div class="card">
      <h3 class="font-semibold mb-3">Tentang Event</h3>
      <div class="text-slate-600 dark:text-slate-300 text-sm leading-relaxed"><?=nl2br(e($event['description']))?></div>
    </div>
    <?php endif; ?>

    <!-- Slot Heatmap -->
    <?php if($sc['total']>0): $pct=round($sc['booked']/$sc['total']*100); ?>
    <div class="card">
      <h3 class="font-semibold mb-3">Ketersediaan Slot</h3>
      <div class="flex items-center gap-4 mb-3">
        <div>
          <p class="text-3xl font-bold text-indigo-600 dark:text-indigo-400"><?=$availSlots?></p>
          <p class="text-xs text-slate-400">slot tersedia</p>
        </div>
        <div class="flex-1">
          <div class="w-full h-3 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
            <div class="h-full rounded-full <?=$pct>=80?'bg-red-500':($pct>=50?'bg-amber-500':'bg-emerald-500')?>" style="width:<?=$pct?>%"></div>
          </div>
          <div class="flex justify-between text-xs text-slate-400 mt-1">
            <span><?=$sc['booked']?> terisi</span>
            <span><?=$sc['total']?> total</span>
          </div>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <!-- Back nav -->
    <div>
      <a href="<?=BASE_URL?>/tenant/events" class="btn btn-secondary btn-sm"><i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Daftar Event</a>
    </div>
  </div>
</div>

<?php layout_close(); ?>