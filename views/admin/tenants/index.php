<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_admin('tenants');
flash_banner($flash??null);
?>
<div class="page-header">
  <div><h2 class="page-title">Tenant</h2><p class="page-subtitle">Kelola dan verifikasi tenant UMKM</p></div>
</div>

<!-- Quick Stats -->
<div class="grid grid-cols-3 gap-4 mb-5">
<?php
$counts=[
  ['label'=>'Total Tenant','status'=>'','color'=>'indigo'],
  ['label'=>'Menunggu Verifikasi','status'=>'PENDING','color'=>'yellow'],
  ['label'=>'Terverifikasi','status'=>'APPROVED','color'=>'green'],
];
foreach($counts as $c):
  $n=(int)(Database::fetch("SELECT COUNT(*) as x FROM tenants WHERE ".($c['status']?"registration_status='{$c['status']}' AND ":'')."deleted_at IS NULL")['x']??0);
?>
  <div class="stat-card">
    <div class="stat-icon bg-<?=$c['color']?>-100 dark:bg-<?=$c['color']?>-900/30">
      <i data-lucide="store" class="w-5 h-5 text-<?=$c['color']?>-600 dark:text-<?=$c['color']?>-400"></i>
    </div>
    <div><p class="text-xs text-slate-500 font-medium"><?=$c['label']?></p><p class="text-2xl font-bold"><?=$n?></p></div>
  </div>
<?php endforeach; ?>
</div>

<!-- Filters -->
<div class="card mb-4 p-4">
  <form method="GET" class="flex flex-wrap gap-3 items-end">
    <div class="flex-1 min-w-40">
      <label class="form-label text-xs">Cari</label>
      <div class="relative"><div class="absolute inset-y-0 left-3 flex items-center"><i data-lucide="search" class="w-3.5 h-3.5 text-slate-400"></i></div>
      <input type="text" name="search" value="<?=e($_GET['search']??'')?>" placeholder="Nama usaha, nama, email..." class="form-input pl-8 text-sm py-1.5"></div>
    </div>
    <div>
      <label class="form-label text-xs">Status</label>
      <select name="status" class="form-select text-sm py-1.5">
        <option value="">Semua</option>
        <option value="PENDING" <?=($_GET['status']??'')==='PENDING'?'selected':''?>>Menunggu</option>
        <option value="APPROVED" <?=($_GET['status']??'')==='APPROVED'?'selected':''?>>Disetujui</option>
        <option value="REJECTED" <?=($_GET['status']??'')==='REJECTED'?'selected':''?>>Ditolak</option>
      </select>
    </div>
    <button type="submit" class="btn btn-primary btn-sm"><i data-lucide="filter" class="w-4 h-4"></i> Filter</button>
    <a href="<?=BASE_URL?>/admin/tenants" class="btn btn-secondary btn-sm">Reset</a>
  </form>
</div>

<!-- Table -->
<div class="card p-0 overflow-hidden">
  <?php if(empty($tenants)): ?>
  <div class="empty-state py-16"><i data-lucide="store" class="empty-state-icon"></i><p>Tidak ada tenant ditemukan</p></div>
  <?php else: ?>
  <div class="overflow-x-auto">
    <table class="data-table">
      <thead><tr><th>#</th><th>Nama Usaha</th><th>Penanggung Jawab</th><th>Kontak</th><th>Status</th><th>Tgl Daftar</th><th>Aksi</th></tr></thead>
      <tbody>
      <?php foreach($tenants as $i=>$t): ?>
      <tr>
        <td class="text-slate-400 text-xs"><?=$paging['offset']+$i+1?></td>
        <td>
          <a href="<?=BASE_URL?>/admin/tenants/<?=$t['id']?>" class="font-medium text-indigo-600 dark:text-indigo-400 hover:underline"><?=e($t['organization_name'])?></a>
          <?php if($t['business_type']): ?><p class="text-xs text-slate-400"><?=e($t['business_type'])?></p><?php endif; ?>
        </td>
        <td>
          <p class="text-sm font-medium"><?=e($t['name'])?></p>
          <p class="text-xs text-slate-400"><?=e($t['email'])?></p>
        </td>
        <td class="text-sm text-slate-500"><?=e($t['contact_phone']??'-')?></td>
        <td><?=status_badge_html($t['registration_status'])?></td>
        <td class="text-slate-400 text-xs whitespace-nowrap"><?=formatDate($t['registered_at'])?></td>
        <td>
          <div class="flex gap-1">
            <a href="<?=BASE_URL?>/admin/tenants/<?=$t['id']?>" class="btn btn-ghost btn-sm btn-icon" title="Detail"><i data-lucide="eye" class="w-3.5 h-3.5"></i></a>
            <?php if($t['registration_status']==='PENDING'): ?>
            <form method="POST" action="<?=BASE_URL?>/admin/tenants/<?=$t['id']?>/approve" class="inline">
              <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
              <button type="submit" class="btn btn-ghost btn-sm btn-icon text-green-500" title="Setujui" data-confirm="Setujui tenant <?=e($t['organization_name'])?>?">
                <i data-lucide="check" class="w-3.5 h-3.5"></i>
              </button>
            </form>
            <button onclick="openModal('reject-<?=$t['id']?>')" class="btn btn-ghost btn-sm btn-icon text-red-500" title="Tolak">
              <i data-lucide="x" class="w-3.5 h-3.5"></i>
            </button>
            <?php reject_modal('reject-'.$t['id'],BASE_URL.'/admin/tenants/'.$t['id'].'/reject'); ?>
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
    <p class="text-xs text-slate-500">Menampilkan <?=$paging['offset']+1?>–<?=min($paging['offset']+$paging['per_page'],$paging['total'])?> dari <?=$paging['total']?> tenant</p>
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
