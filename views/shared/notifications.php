<?php
require_once ROOT_PATH.'/components/ui/macros.php';
// Determine which layout to use based on role
$role=Auth::user()['role']??'';
if($role===ROLE_ADMIN) layout_open_admin('notifications');
elseif($role===ROLE_PIC) layout_open_pic('notifications');
else layout_open_tenant('notifications');
flash_banner($flash??null);
?>
<div class="page-header">
  <div><h2 class="page-title">Notifikasi</h2><p class="page-subtitle">Semua notifikasi sistem untuk Anda</p></div>
  <?php if(!empty($notifs)): ?>
  <form method="POST" action="<?=BASE_URL?>/<?=$role===ROLE_ADMIN?'admin':($role===ROLE_PIC?'pic':'tenant')?>/notifications/mark-all-read">
    <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
    <button type="submit" class="btn btn-secondary btn-sm"><i data-lucide="check-check" class="w-4 h-4"></i> Tandai Semua Dibaca</button>
  </form>
  <?php endif; ?>
</div>

<div class="card p-0 divide-y divide-slate-100 dark:divide-slate-700">
  <?php if(empty($notifs)): ?>
  <div class="empty-state py-16">
    <i data-lucide="bell-off" class="empty-state-icon"></i>
    <p>Tidak ada notifikasi</p>
  </div>
  <?php else: ?>
  <?php foreach($notifs as $n):
    $nc=['SUCCESS'=>'emerald','ERROR'=>'red','WARNING'=>'amber','INFO'=>'blue'][$n['type']]??'indigo';
    $icon=['SUCCESS'=>'check-circle','ERROR'=>'x-circle','WARNING'=>'alert-triangle','INFO'=>'info'][$n['type']]??'bell';
    $rolePrefix=$role===ROLE_ADMIN?'admin':($role===ROLE_PIC?'pic':'tenant');
  ?>
  <div class="flex items-start gap-4 p-4 <?=$n['is_read']?'opacity-60':''?> hover:bg-slate-50 dark:hover:bg-slate-700/40 transition-colors">
    <div class="w-9 h-9 rounded-full bg-<?=$nc?>-100 dark:bg-<?=$nc?>-900/30 flex items-center justify-center flex-shrink-0 mt-0.5">
      <i data-lucide="<?=$icon?>" class="w-4 h-4 text-<?=$nc?>-600 dark:text-<?=$nc?>-400"></i>
    </div>
    <div class="flex-1 min-w-0">
      <div class="flex items-start justify-between gap-2">
        <p class="font-medium text-sm text-slate-800 dark:text-slate-100"><?=e($n['title'])?></p>
        <span class="text-[11px] text-slate-400 whitespace-nowrap flex-shrink-0"><?=timeAgo($n['created_at'])?></span>
      </div>
      <p class="text-xs text-slate-500 mt-0.5 leading-relaxed"><?=e($n['message'])?></p>
      <div class="flex items-center gap-2 mt-2">
        <?php if($n['action_url']): ?>
        <a href="<?=e($n['action_url'])?>" class="text-xs text-indigo-500 hover:underline inline-flex items-center gap-1">
          Lihat Detail <i data-lucide="arrow-right" class="w-3 h-3"></i>
        </a>
        <?php endif; ?>
        <?php if(!$n['is_read']): ?>
        <form method="POST" action="<?=BASE_URL?>/<?=$rolePrefix?>/notifications/<?=$n['id']?>/mark-read" class="inline">
          <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
          <button type="submit" class="text-xs text-slate-400 hover:text-slate-600 inline-flex items-center gap-1">
            <i data-lucide="check" class="w-3 h-3"></i> Tandai dibaca
          </button>
        </form>
        <?php endif; ?>
      </div>
    </div>
    <?php if(!$n['is_read']): ?>
    <div class="w-2 h-2 rounded-full bg-<?=$nc?>-500 flex-shrink-0 mt-2"></div>
    <?php endif; ?>
  </div>
  <?php endforeach; ?>
  <?php endif; ?>
</div>

<?php layout_close(); ?>