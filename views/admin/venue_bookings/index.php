<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_admin('venue-bookings');
flash_banner($flash??null);
?>
<div class="page-header">
  <div><h2 class="page-title">Pemesanan Venue</h2><p class="page-subtitle">Tinjau dan kelola permintaan pemesanan venue dari penyelenggara</p></div>
</div>

<!-- Filters -->
<div class="card mb-4 p-4">
  <form method="GET" class="flex flex-wrap gap-3 items-end">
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
    <a href="<?=BASE_URL?>/admin/venue-bookings" class="btn btn-secondary btn-sm">Reset</a>
  </form>
</div>

<!-- Table -->
<div class="card p-0 overflow-hidden">
  <?php if(empty($bookings)): ?>
  <div class="empty-state py-16"><i data-lucide="calendar-off" class="empty-state-icon"></i><p>Tidak ada pemesanan ditemukan</p></div>
  <?php else: ?>
  <div class="overflow-x-auto">
    <table class="data-table">
      <thead><tr><th>#</th><th>Venue</th><th>Organizer</th><th>Event</th><th>Tanggal Booking</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
      <?php foreach($bookings as $i=>$bk): $rb=statusBadge($bk['status']); ?>
      <tr>
        <td class="text-slate-400 text-xs"><?=$paging['offset']+$i+1?></td>
        <td>
          <p class="font-medium text-sm"><?=e($bk['venue_name']??'-')?></p>
        </td>
        <td class="text-sm text-slate-500"><?=e($bk['organization_name']??'-')?></td>
        <td class="text-sm text-slate-500"><?=e($bk['event_name']??'-')?></td>
        <td class="text-xs text-slate-500 whitespace-nowrap">
          <p><?=formatDate($bk['booking_start'],'d M Y')?></p>
          <p class="text-slate-400">s/d <?=formatDate($bk['booking_end'],'d M Y')?></p>
        </td>
        <td><span class="badge badge-<?=$rb['color']?>"><?=$rb['label']?></span></td>
        <td>
          <div class="flex gap-1">
            <a href="<?=BASE_URL?>/admin/venue-bookings/<?=$bk['id']?>" class="btn btn-secondary btn-sm btn-icon"><i data-lucide="eye" class="w-3.5 h-3.5"></i></a>
            <?php if($bk['status']==='PENDING'): ?>
            <button onclick="openModal('approve-<?=$bk['id']?>')" class="btn btn-ghost btn-sm btn-icon text-green-500" title="Setujui"><i data-lucide="check" class="w-3.5 h-3.5"></i></button>
            <!-- Approve Modal (with final price) -->
            <div id="approve-<?=$bk['id']?>" class="modal-overlay">
              <div class="modal-box p-6">
                <h3 class="font-semibold mb-3">Setujui Pemesanan</h3>
                <form method="POST" action="<?=BASE_URL?>/admin/venue-bookings/<?=$bk['id']?>/approve">
                  <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
                  <div class="mb-4">
                    <label class="form-label">Harga Final (Rp) — opsional</label>
                    <input type="number" name="final_price" class="form-input" min="0" placeholder="0">
                    <p class="form-hint">Kosongkan jika tidak ada biaya</p>
                  </div>
                  <div class="flex gap-2 justify-end">
                    <button type="button" onclick="closeModal('approve-<?=$bk['id']?>')" class="btn btn-secondary btn-sm">Batal</button>
                    <button type="submit" class="btn btn-success btn-sm"><i data-lucide="check-circle" class="w-4 h-4"></i> Setujui</button>
                  </div>
                </form>
              </div>
            </div>
            <button onclick="openModal('reject-<?=$bk['id']?>')" class="btn btn-ghost btn-sm btn-icon text-red-500" title="Tolak"><i data-lucide="x" class="w-3.5 h-3.5"></i></button>
            <?php reject_modal('reject-'.$bk['id'],BASE_URL.'/admin/venue-bookings/'.$bk['id'].'/reject'); ?>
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
    <p class="text-xs text-slate-500"><?=$paging['offset']+1?>–<?=min($paging['offset']+$paging['per_page'],$paging['total'])?> dari <?=$paging['total']?></p>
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