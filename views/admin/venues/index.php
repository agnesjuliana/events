<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_admin('venues');
flash_banner($flash??null);
?>
<div class="page-header">
  <div><h2 class="page-title">Venue</h2><p class="page-subtitle">Kelola tempat pelaksanaan event</p></div>
  <a href="<?=BASE_URL?>/admin/venues/create" class="btn btn-primary btn-sm"><i data-lucide="plus" class="w-4 h-4"></i> Tambah Venue</a>
</div>

<!-- Filters -->
<div class="card mb-4 p-4">
  <form method="GET" class="flex flex-wrap gap-3 items-end">
    <div class="flex-1 min-w-40">
      <label class="form-label text-xs">Cari Venue</label>
      <div class="relative"><div class="absolute inset-y-0 left-3 flex items-center pointer-events-none"><i data-lucide="search" class="w-3.5 h-3.5 text-slate-400"></i></div>
      <input type="text" name="search" value="<?=e($_GET['search']??'')?>" placeholder="Nama atau alamat venue..." class="form-input pl-8 text-sm py-1.5"></div>
    </div>
    <div>
      <label class="form-label text-xs">Status</label>
      <select name="status" class="form-select text-sm py-1.5">
        <option value="">Semua</option>
        <option value="ACTIVE" <?=($_GET['status']??'')==='ACTIVE'?'selected':''?>>Aktif</option>
        <option value="INACTIVE" <?=($_GET['status']??'')==='INACTIVE'?'selected':''?>>Nonaktif</option>
        <option value="MAINTENANCE" <?=($_GET['status']??'')==='MAINTENANCE'?'selected':''?>>Maintenance</option>
      </select>
    </div>
    <button type="submit" class="btn btn-primary btn-sm"><i data-lucide="filter" class="w-4 h-4"></i> Filter</button>
    <a href="<?=BASE_URL?>/admin/venues" class="btn btn-secondary btn-sm">Reset</a>
  </form>
</div>

<!-- Venue Grid -->
<?php if(empty($venues)): ?>
<div class="card">
  <div class="empty-state py-16"><i data-lucide="building-2" class="empty-state-icon"></i><p>Belum ada venue terdaftar</p>
    <a href="<?=BASE_URL?>/admin/venues/create" class="btn btn-primary btn-sm mt-4"><i data-lucide="plus" class="w-4 h-4"></i> Tambah Venue Pertama</a>
  </div>
</div>
<?php else: ?>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
  <?php foreach($venues as $v):
    $statusColor=['ACTIVE'=>'green','INACTIVE'=>'gray','MAINTENANCE'=>'yellow'][$v['status']]??'gray';
    $pendingBookings=(int)(Database::fetch("SELECT COUNT(*) as c FROM venue_bookings WHERE venue_id=? AND status='PENDING' AND deleted_at IS NULL",[$v['id']])['c']??0);
  ?>
  <div class="card group hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
    <!-- Image or placeholder -->
    <div class="relative w-full h-36 rounded-xl overflow-hidden mb-4 bg-slate-100 dark:bg-slate-700 flex items-center justify-center">
      <?php if($v['image_url']): ?>
        <img src="<?=e($v['image_url'])?>" alt="<?=e($v['name'])?>" class="w-full h-full object-cover">
      <?php else: ?>
        <i data-lucide="building-2" class="w-10 h-10 text-slate-300"></i>
      <?php endif; ?>
      <div class="absolute top-2 right-2">
        <span class="badge badge-<?=$statusColor?> shadow"><?=e($v['status']??'')?></span>
      </div>
      <?php if($pendingBookings>0): ?>
      <div class="absolute top-2 left-2">
        <span class="badge badge-yellow shadow"><?=$pendingBookings?> booking menunggu</span>
      </div>
      <?php endif; ?>
    </div>

    <h3 class="font-semibold text-slate-800 dark:text-slate-100 mb-1"><?=e($v['name'])?></h3>
    <div class="flex items-start gap-1.5 text-slate-400 text-xs mb-1">
      <i data-lucide="map-pin" class="w-3.5 h-3.5 flex-shrink-0 mt-0.5"></i>
      <span class="line-clamp-1"><?=e($v['address']??'-')?></span>
    </div>
    <div class="flex items-center gap-3 text-xs text-slate-400 mb-3">
      <span class="flex items-center gap-1"><i data-lucide="users" class="w-3 h-3"></i><?=number_format($v['capacity']??0)?> orang</span>
      <?php if($v['lowest_price']): ?>
      <span class="flex items-center gap-1"><i data-lucide="tag" class="w-3 h-3"></i><?=formatRupiah($v['lowest_price'])?></span>
      <?php endif; ?>
    </div>

    <div class="flex gap-2 pt-2 border-t border-slate-100 dark:border-slate-700">
      <a href="<?=BASE_URL?>/admin/venues/<?=$v['id']?>" class="btn btn-secondary btn-sm flex-1 justify-center"><i data-lucide="eye" class="w-3.5 h-3.5"></i> Detail</a>
      <a href="<?=BASE_URL?>/admin/venues/<?=$v['id']?>/edit" class="btn btn-ghost btn-sm btn-icon"><i data-lucide="pencil" class="w-3.5 h-3.5"></i></a>
      <form method="POST" action="<?=BASE_URL?>/admin/venues/<?=$v['id']?>/delete" class="inline">
        <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
        <button type="submit" class="btn btn-ghost btn-sm btn-icon text-red-400" data-confirm="Hapus venue <?=e($v['name'])?>?">
          <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
        </button>
      </form>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Pagination for grid -->
<?php if($paging['total_pages']>1): ?>
<div class="flex items-center justify-between mt-4 card p-3">
  <p class="text-xs text-slate-500"><?=$paging['offset']+1?>–<?=min($paging['offset']+$paging['per_page'],$paging['total'])?> dari <?=$paging['total']?> venue</p>
  <div class="flex gap-1">
    <?php if($paging['has_prev']): ?><a href="?<?=http_build_query(array_merge($_GET,['page'=>$paging['current']-1]))?>" class="btn btn-secondary btn-sm">← Prev</a><?php endif; ?>
    <span class="btn btn-secondary btn-sm cursor-default"><?=$paging['current']?>/<?=$paging['total_pages']?></span>
    <?php if($paging['has_next']): ?><a href="?<?=http_build_query(array_merge($_GET,['page'=>$paging['current']+1]))?>" class="btn btn-secondary btn-sm">Next →</a><?php endif; ?>
  </div>
</div>
<?php endif; ?>
<?php endif; ?>

<?php layout_close(); ?>