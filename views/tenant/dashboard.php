<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_tenant('dashboard');
flash_banner($flash??null);
$user=Auth::user();
$tenantStatus=$stats['reg_status']??TENANT_PENDING;
?>

<!-- Verification Banner -->
<?php if($tenantStatus!==TENANT_APPROVED): ?>
<div class="rounded-2xl p-5 mb-6 <?=$tenantStatus===TENANT_PENDING?'bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800':'bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-800'?> flex items-start gap-4">
  <div class="w-10 h-10 rounded-full <?=$tenantStatus===TENANT_PENDING?'bg-amber-100 text-amber-600':'bg-red-100 text-red-600'?> flex items-center justify-center flex-shrink-0 mt-0.5">
    <i data-lucide="<?=$tenantStatus===TENANT_PENDING?'clock':'alert-circle'?>" class="w-5 h-5"></i>
  </div>
  <div>
    <p class="font-semibold <?=$tenantStatus===TENANT_PENDING?'text-amber-700 dark:text-amber-300':'text-red-700 dark:text-red-300'?>">
      <?=$tenantStatus===TENANT_PENDING?'Akun Sedang Diverifikasi':'Akun Ditolak'?>
    </p>
    <p class="text-sm <?=$tenantStatus===TENANT_PENDING?'text-amber-600 dark:text-amber-400':'text-red-600 dark:text-red-400'?> mt-1">
      <?=$tenantStatus===TENANT_PENDING?'Akun Anda sedang ditinjau oleh Admin Disporapar. Anda akan dapat mendaftar ke event setelah akun diverifikasi.':'Akun Anda ditolak. Silakan hubungi Admin Disporapar untuk informasi lebih lanjut.'?>
    </p>
    <?php if($tenantStatus===TENANT_PENDING): ?>
    <a href="<?=BASE_URL?>/tenant/profile" class="inline-flex items-center gap-1.5 text-xs font-medium text-amber-700 hover:underline mt-2">
      <i data-lucide="user" class="w-3.5 h-3.5"></i> Lengkapi profil Anda →
    </a>
    <?php endif; ?>
  </div>
</div>
<?php endif; ?>

<div class="page-header">
  <div>
    <h2 class="page-title">Dashboard</h2>
    <p class="page-subtitle">Selamat datang, <?=e($user['name']??'')?>!</p>
  </div>
  <?php if($tenantStatus===TENANT_APPROVED): ?>
  <a href="<?=BASE_URL?>/tenant/events" class="btn btn-primary btn-sm">
    <i data-lucide="search" class="w-4 h-4"></i> Cari Event
  </a>
  <?php endif; ?>
</div>

<!-- Stats (only show if approved) -->
<?php if($tenantStatus===TENANT_APPROVED): ?>
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
  <?php $cards=[
    ['label'=>'Total Pendaftaran','val'=>$stats['total_regs'],'icon'=>'clipboard-list','color'=>'indigo','href'=>'/tenant/registrations'],
    ['label'=>'Disetujui','val'=>$stats['approved_regs'],'icon'=>'check-circle','color'=>'emerald','href'=>'/tenant/registrations?status=APPROVED'],
    ['label'=>'Menunggu','val'=>$stats['pending_regs'],'icon'=>'clock','color'=>'yellow','href'=>'/tenant/registrations?status=PENDING'],
    ['label'=>'Slot Ditetapkan','val'=>$stats['assigned_slots'],'icon'=>'map-pin','color'=>'purple','href'=>'/tenant/slots'],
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
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

  <!-- Upcoming Events -->
  <div class="card lg:col-span-2">
    <div class="flex items-center justify-between mb-4">
      <h3 class="font-semibold">Event Mendatang</h3>
      <a href="<?=BASE_URL?>/tenant/events" class="text-xs text-orange-500 hover:underline">Cari event →</a>
    </div>
    <?php if(empty($upcomingEvents)): ?>
    <div class="empty-state py-8">
      <i data-lucide="calendar-x" class="empty-state-icon"></i>
      <p class="text-sm">Tidak ada event mendatang yang Anda ikuti</p>
      <?php if($tenantStatus===TENANT_APPROVED): ?>
      <a href="<?=BASE_URL?>/tenant/events" class="btn btn-primary btn-sm mt-3"><i data-lucide="search" class="w-4 h-4"></i> Cari Event</a>
      <?php endif; ?>
    </div>
    <?php else: ?>
    <div class="space-y-3">
      <?php foreach($upcomingEvents as $ev): $b=statusBadge($ev['registration_status']??''); ?>
      <div class="flex items-start gap-3 p-3.5 border border-slate-100 dark:border-slate-700 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
        <div class="flex-shrink-0 text-center bg-indigo-50 dark:bg-indigo-950/40 rounded-xl p-2 w-12">
          <p class="text-xs font-bold text-indigo-600"><?=date('d',strtotime($ev['event_start']))?></p>
          <p class="text-[10px] text-indigo-400"><?=strtoupper(date('M',strtotime($ev['event_start'])))?></p>
        </div>
        <div class="flex-1 min-w-0">
          <a href="<?=BASE_URL?>/tenant/events/<?=$ev['id']?>" class="font-medium text-sm hover:text-indigo-600"><?=e($ev['name'])?></a>
          <p class="text-xs text-slate-400 mt-0.5"><?=e($ev['venue_name']??$ev['external_venue_name']??'Venue TBD')?></p>
        </div>
        <span class="badge badge-<?=$b['color']?> flex-shrink-0"><?=$b['label']?></span>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <!-- Sidebar: Open Events + Notifications -->
  <div class="space-y-4">

    <!-- Open Events to Register -->
    <?php if($tenantStatus===TENANT_APPROVED && !empty($openEvents)): ?>
    <div class="card">
      <div class="flex items-center justify-between mb-3">
        <h3 class="font-semibold text-sm">Buka Pendaftaran</h3>
        <a href="<?=BASE_URL?>/tenant/events" class="text-xs text-orange-500 hover:underline">Semua →</a>
      </div>
      <div class="space-y-2.5">
        <?php foreach($openEvents as $ev): ?>
        <a href="<?=BASE_URL?>/tenant/registrations/create/<?=$ev['id']?>"
           class="flex items-center gap-2.5 p-2.5 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors group">
          <div class="w-7 h-7 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center flex-shrink-0">
            <i data-lucide="calendar-plus" class="w-3.5 h-3.5 text-emerald-600"></i>
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-sm font-medium truncate group-hover:text-emerald-600"><?=e($ev['name'])?></p>
            <p class="text-xs text-slate-400"><?=formatDate($ev['event_start'])?></p>
          </div>
          <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-300 flex-shrink-0"></i>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

    <!-- Recent Notifications -->
    <?php if(!empty($notifications)): ?>
    <div class="card">
      <div class="flex items-center justify-between mb-3">
        <h3 class="font-semibold text-sm">Notifikasi</h3>
        <a href="<?=BASE_URL?>/tenant/notifications" class="text-xs text-orange-500 hover:underline">Semua →</a>
      </div>
      <div class="space-y-2.5">
        <?php foreach($notifications as $n): ?>
        <div class="flex items-start gap-2.5 <?=$n['is_read']?'opacity-60':''?>">
          <?php $nc=['SUCCESS'=>'emerald','ERROR'=>'red','WARNING'=>'amber','INFO'=>'blue'][$n['type']]??'indigo'; ?>
          <div class="w-7 h-7 rounded-full bg-<?=$nc?>-100 dark:bg-<?=$nc?>-900/30 flex items-center justify-center flex-shrink-0 mt-0.5">
            <i data-lucide="bell" class="w-3 h-3 text-<?=$nc?>-600"></i>
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-xs font-medium text-slate-700 dark:text-slate-200 leading-tight"><?=e($n['title'])?></p>
            <p class="text-[11px] text-slate-400 mt-0.5"><?=timeAgo($n['created_at'])?></p>
          </div>
          <?php if(!$n['is_read']): ?><div class="w-2 h-2 rounded-full bg-orange-500 flex-shrink-0 mt-1.5"></div><?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php layout_close(); ?>