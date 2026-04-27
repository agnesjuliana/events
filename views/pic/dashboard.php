<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_pic('dashboard');
flash_banner($flash??null);
$orgName=$org['organization_name']??'';
?>
<div class="page-header">
  <div>
    <h2 class="page-title">Dashboard</h2>
    <p class="page-subtitle">Selamat datang, <?=e(Auth::user()['name']??'')?>! &mdash; <?=e($orgName)?></p>
  </div>
  <a href="<?=BASE_URL?>/pic/events/create" class="btn btn-primary btn-sm">
    <i data-lucide="plus" class="w-4 h-4"></i> Buat Event Baru
  </a>
</div>

<!-- Stats -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
  <?php $cards=[
    ['label'=>'Total Event','val'=>$stats['my_events'],'icon'=>'calendar','color'=>'indigo','href'=>'/pic/events'],
    ['label'=>'Event Disetujui','val'=>$stats['approved_events'],'icon'=>'check-circle','color'=>'emerald','href'=>'/pic/events?status=APPROVED'],
    ['label'=>'Pendaftaran Masuk','val'=>$stats['total_regs'],'icon'=>'clipboard-list','color'=>'blue','href'=>'/pic/registrations'],
    ['label'=>'Menunggu Tinjau','val'=>$stats['pending_regs'],'icon'=>'clock','color'=>'yellow','href'=>'/pic/registrations?status=PENDING'],
  ];
  foreach($cards as $c): ?>
  <a href="<?=BASE_URL?><?=$c['href']?>" class="stat-card hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
    <div class="stat-icon bg-<?=$c['color']?>-100 dark:bg-<?=$c['color']?>-900/30">
      <i data-lucide="<?=$c['icon']?>" class="w-5 h-5 text-<?=$c['color']?>-600 dark:text-<?=$c['color']?>-400"></i>
    </div>
    <div>
      <p class="text-xs text-slate-500 font-medium"><?=$c['label']?></p>
      <p class="text-2xl font-bold text-slate-800 dark:text-slate-100"><?=$c['val']?></p>
    </div>
  </a>
  <?php endforeach; ?>
</div>

<!-- Action banner -->
<?php if($stats['pending_regs']>0): ?>
<div class="bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 rounded-xl p-4 mb-6 flex items-center gap-3">
  <i data-lucide="bell" class="w-5 h-5 text-amber-500 flex-shrink-0"></i>
  <div class="flex-1">
    <p class="text-sm font-medium text-amber-700 dark:text-amber-300">Ada <strong><?=$stats['pending_regs']?> pendaftaran</strong> yang menunggu tinjauan Anda.</p>
  </div>
  <a href="<?=BASE_URL?>/pic/registrations?status=PENDING" class="btn btn-sm bg-amber-500 hover:bg-amber-600 text-white border-0">Tinjau Sekarang →</a>
</div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

  <!-- Recent Events -->
  <div class="card">
    <div class="flex items-center justify-between mb-4">
      <h3 class="font-semibold">Event Saya</h3>
      <a href="<?=BASE_URL?>/pic/events" class="text-xs text-emerald-500 hover:underline">Lihat semua →</a>
    </div>
    <?php if(empty($recentEvents)): ?>
    <div class="empty-state py-8">
      <i data-lucide="calendar-x" class="empty-state-icon"></i>
      <p class="text-sm">Belum ada event</p>
      <a href="<?=BASE_URL?>/pic/events/create" class="btn btn-primary btn-sm mt-3"><i data-lucide="plus" class="w-4 h-4"></i> Buat Event</a>
    </div>
    <?php else: ?>
    <div class="space-y-2.5">
      <?php foreach($recentEvents as $ev): $b=statusBadge($ev['status']); ?>
      <a href="<?=BASE_URL?>/pic/events/<?=$ev['id']?>"
         class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors border border-slate-100 dark:border-slate-700">
        <div class="w-9 h-9 rounded-xl bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center flex-shrink-0">
          <i data-lucide="calendar" class="w-4 h-4 text-emerald-600"></i>
        </div>
        <div class="flex-1 min-w-0">
          <p class="font-medium text-sm truncate"><?=e($ev['name'])?></p>
          <p class="text-xs text-slate-400"><?=formatDate($ev['event_start'])?> · <?=$ev['reg_count']?> pendaftar</p>
        </div>
        <span class="badge badge-<?=$b['color']?> flex-shrink-0"><?=$b['label']?></span>
      </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <!-- Pending Registrations -->
  <div class="card">
    <div class="flex items-center justify-between mb-4">
      <h3 class="font-semibold">Pendaftaran Terbaru</h3>
      <a href="<?=BASE_URL?>/pic/registrations" class="text-xs text-emerald-500 hover:underline">Lihat semua →</a>
    </div>
    <?php if(empty($pendingRegs)): ?>
    <div class="empty-state py-8"><i data-lucide="inbox" class="empty-state-icon"></i><p class="text-sm">Tidak ada pendaftaran menunggu</p></div>
    <?php else: ?>
    <div class="space-y-2.5">
      <?php foreach($pendingRegs as $r): ?>
      <a href="<?=BASE_URL?>/pic/registrations/<?=$r['id']?>"
         class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors border border-amber-100 dark:border-amber-900/30">
        <div class="w-8 h-8 rounded-full bg-orange-100 flex items-center justify-center text-orange-600 font-bold text-xs flex-shrink-0">
          <?=strtoupper(substr($r['organization_name'],0,1))?>
        </div>
        <div class="flex-1 min-w-0">
          <p class="font-medium text-sm truncate"><?=e($r['organization_name'])?></p>
          <p class="text-xs text-slate-400"><?=e($r['event_name'])?> · <?=timeAgo($r['registered_at'])?></p>
        </div>
        <span class="badge badge-yellow flex-shrink-0">Menunggu</span>
      </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <!-- Quick Links -->
  <div class="card lg:col-span-2">
    <h3 class="font-semibold mb-4">Aksi Cepat</h3>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
      <?php $quickLinks=[
        ['href'=>'/pic/events/create','icon'=>'calendar-plus','label'=>'Buat Event','color'=>'indigo'],
        ['href'=>'/pic/venue-bookings/create','icon'=>'building-2','label'=>'Pesan Venue','color'=>'purple'],
        ['href'=>'/pic/registrations?status=PENDING','icon'=>'badge-check','label'=>'Tinjau Pendaftaran','color'=>'amber'],
        ['href'=>'/pic/attendance','icon'=>'scan-line','label'=>'Kelola Absensi','color'=>'emerald'],
      ];
      foreach($quickLinks as $ql): ?>
      <a href="<?=BASE_URL?><?=$ql['href']?>"
         class="flex flex-col items-center p-4 rounded-xl border border-slate-100 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors text-center group">
        <div class="w-10 h-10 rounded-xl bg-<?=$ql['color']?>-100 dark:bg-<?=$ql['color']?>-900/30 flex items-center justify-center mb-2 group-hover:scale-105 transition-transform">
          <i data-lucide="<?=$ql['icon']?>" class="w-5 h-5 text-<?=$ql['color']?>-600 dark:text-<?=$ql['color']?>-400"></i>
        </div>
        <span class="text-xs font-medium text-slate-600 dark:text-slate-300"><?=$ql['label']?></span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<?php layout_close(); ?>