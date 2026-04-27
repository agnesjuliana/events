<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_admin('registrations');
flash_banner($flash??null);
?>
<div class="page-header">
  <div><h2 class="page-title">Pendaftaran Event</h2><p class="page-subtitle">Kelola dan tinjau pendaftaran tenant ke event</p></div>
</div>

<!-- Filters -->
<div class="card mb-4 p-4">
  <form method="GET" class="flex flex-wrap gap-3 items-end">
    <div class="flex-1 min-w-40">
      <label class="form-label text-xs">Cari</label>
      <div class="relative"><div class="absolute inset-y-0 left-3 flex items-center pointer-events-none"><i data-lucide="search" class="w-3.5 h-3.5 text-slate-400"></i></div>
      <input type="text" name="search" value="<?=e($_GET['search']??'')?>" placeholder="Nama event atau tenant..." class="form-input pl-8 text-sm py-1.5"></div>
    </div>
    <div>
      <label class="form-label text-xs">Event</label>
      <select name="event_id" class="form-select text-sm py-1.5">
        <option value="">Semua Event</option>
        <?php foreach($events as $ev): ?>
        <option value="<?=$ev['id']?>" <?=($_GET['event_id']??'')===$ev['id']?'selected':''?>><?=e(truncate($ev['name'],40))?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="form-label text-xs">Status</label>
      <select name="status" class="form-select text-sm py-1.5">
        <option value="">Semua</option>
        <?php foreach(['PENDING'=>'Menunggu','APPROVED'=>'Disetujui','REJECTED'=>'Ditolak','CANCELLED'=>'Dibatalkan'] as $v=>$l): ?>
        <option value="<?=$v?>" <?=($_GET['status']??'')===$v?'selected':''?>><?=$l?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <button type="submit" class="btn btn-primary btn-sm"><i data-lucide="filter" class="w-4 h-4"></i> Filter</button>
    <a href="<?=BASE_URL?>/admin/registrations" class="btn btn-secondary btn-sm">Reset</a>
  </form>
</div>

<!-- Table -->
<div class="card p-0 overflow-hidden">
  <?php if(empty($registrations)): ?>
  <div class="empty-state py-16"><i data-lucide="clipboard-x" class="empty-state-icon"></i><p>Tidak ada pendaftaran ditemukan</p></div>
  <?php else: ?>
  <div class="overflow-x-auto">
    <table class="data-table">
      <thead><tr><th>#</th><th>Tenant</th><th>Event</th><th>Status</th><th>Tgl Daftar</th><th>Aksi</th></tr></thead>
      <tbody>
      <?php foreach($registrations as $i=>$r): $rb=statusBadge($r['registration_status']); ?>
      <tr>
        <td class="text-slate-400 text-xs"><?=$paging['offset']+$i+1?></td>
        <td>
          <p class="font-medium text-sm"><?=e($r['organization_name']??'-')?></p>
          <p class="text-xs text-slate-400"><?=e($r['tenant_user_name']??'')?></p>
        </td>
        <td>
          <p class="text-sm font-medium text-indigo-600 dark:text-indigo-400"><?=e($r['event_name']??'-')?></p>
          <p class="text-xs text-slate-400"><?=formatDate($r['event_start'])?></p>
        </td>
        <td><span class="badge badge-<?=$rb['color']?>"><?=$rb['label']?></span></td>
        <td class="text-xs text-slate-400 whitespace-nowrap"><?=formatDate($r['registered_at'])?></td>
        <td>
          <div class="flex gap-1">
            <a href="<?=BASE_URL?>/admin/registrations/<?=$r['id']?>" class="btn btn-secondary btn-sm btn-icon" title="Detail"><i data-lucide="eye" class="w-3.5 h-3.5"></i></a>
            <?php if($r['registration_status']==='PENDING'): ?>
            <form method="POST" action="<?=BASE_URL?>/admin/registrations/<?=$r['id']?>/approve" class="inline">
              <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
              <button type="submit" class="btn btn-ghost btn-sm btn-icon text-green-500" data-confirm="Setujui pendaftaran ini?"><i data-lucide="check" class="w-3.5 h-3.5"></i></button>
            </form>
            <button onclick="openModal('reject-<?=$r['id']?>')" class="btn btn-ghost btn-sm btn-icon text-red-500"><i data-lucide="x" class="w-3.5 h-3.5"></i></button>
            <?php reject_modal('reject-'.$r['id'],BASE_URL.'/admin/registrations/'.$r['id'].'/reject'); ?>
            <?php endif; ?>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php if($paging['total_pages']>1): ?>
  <div class="flex items-center justify-between px-4 py-3 border-t border-slate-100 dark:border-slate-700">
    <p class="text-xs text-slate-500"><?=$paging['offset']+1?>–<?=min($paging['offset']+$paging['per_page'],$paging['total'])?> dari <?=$paging['total']?> pendaftaran</p>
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