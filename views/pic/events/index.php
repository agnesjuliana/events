<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_pic('events');
flash_banner($flash??null);
?>
<div class="page-header">
  <div><h2 class="page-title">Event Saya</h2><p class="page-subtitle">Kelola event yang Anda selenggarakan</p></div>
  <a href="<?=BASE_URL?>/pic/events/create" class="btn btn-primary btn-sm"><i data-lucide="plus" class="w-4 h-4"></i> Buat Event</a>
</div>

<!-- Filters -->
<div class="card mb-4 p-4">
  <form method="GET" class="flex flex-wrap gap-3 items-end">
    <div class="flex-1 min-w-40">
      <label class="form-label text-xs">Cari</label>
      <div class="relative"><div class="absolute inset-y-0 left-3 flex items-center pointer-events-none"><i data-lucide="search" class="w-3.5 h-3.5 text-slate-400"></i></div>
      <input type="text" name="search" value="<?=e($_GET['search']??'')?>" placeholder="Nama event..." class="form-input pl-8 text-sm py-1.5"></div>
    </div>
    <div>
      <label class="form-label text-xs">Status</label>
      <select name="status" class="form-select text-sm py-1.5">
        <option value="">Semua</option>
        <?php foreach(['DRAFT'=>'Draft','PENDING_APPROVAL'=>'Menunggu Persetujuan','APPROVED'=>'Disetujui','REJECTED'=>'Ditolak','ONGOING'=>'Berlangsung','COMPLETED'=>'Selesai','CANCELLED'=>'Dibatalkan'] as $v=>$l): ?>
        <option value="<?=$v?>" <?=($_GET['status']??'')===$v?'selected':''?>><?=$l?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <button type="submit" class="btn btn-primary btn-sm"><i data-lucide="filter" class="w-4 h-4"></i> Filter</button>
    <a href="<?=BASE_URL?>/pic/events" class="btn btn-secondary btn-sm">Reset</a>
  </form>
</div>

<?php if(empty($events)): ?>
<div class="card"><div class="empty-state py-16">
  <i data-lucide="calendar-x" class="empty-state-icon"></i><p>Belum ada event</p>
  <a href="<?=BASE_URL?>/pic/events/create" class="btn btn-primary btn-sm mt-4"><i data-lucide="plus" class="w-4 h-4"></i> Buat Event Pertama</a>
</div></div>
<?php else: ?>
<div class="card p-0 overflow-hidden">
  <div class="overflow-x-auto">
    <table class="data-table">
      <thead><tr><th>#</th><th>Nama Event</th><th>Tanggal</th><th>Slot</th><th>Pendaftar</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
      <?php foreach($events as $i=>$ev):
        $sc=Event::countSlots($ev['id']);
        $b=statusBadge($ev['status']);
        $regCount=(int)(Database::fetch("SELECT COUNT(*) as c FROM event_registrations WHERE event_id=? AND deleted_at IS NULL",[$ev['id']])['c']??0);
      ?>
      <tr>
        <td class="text-slate-400 text-xs"><?=$paging['offset']+$i+1?></td>
        <td>
          <a href="<?=BASE_URL?>/pic/events/<?=$ev['id']?>" class="font-medium text-emerald-600 dark:text-emerald-400 hover:underline"><?=e(truncate($ev['name'],40))?></a>
          <p class="text-xs text-slate-400"><?=e($ev['venue_name']??$ev['external_venue_name']??'Venue TBD')?></p>
        </td>
        <td class="text-xs text-slate-500 whitespace-nowrap">
          <p><?=formatDate($ev['event_start'])?></p>
          <p class="text-slate-400">s/d <?=formatDate($ev['event_end'])?></p>
        </td>
        <td>
          <span class="text-sm font-medium"><?=$sc['booked']?>/<?=$sc['total']?></span>
        </td>
        <td class="text-sm font-medium"><?=$regCount?></td>
        <td><span class="badge badge-<?=$b['color']?>"><?=$b['label']?></span></td>
        <td>
          <div class="flex gap-1">
            <a href="<?=BASE_URL?>/pic/events/<?=$ev['id']?>" class="btn btn-ghost btn-sm btn-icon"><i data-lucide="eye" class="w-3.5 h-3.5"></i></a>
            <?php if(in_array($ev['status'],['DRAFT','REJECTED'])): ?>
            <a href="<?=BASE_URL?>/pic/events/<?=$ev['id']?>/edit" class="btn btn-ghost btn-sm btn-icon"><i data-lucide="pencil" class="w-3.5 h-3.5"></i></a>
            <?php endif; ?>
            <?php if($ev['status']==='DRAFT'): ?>
            <form method="POST" action="<?=BASE_URL?>/pic/events/<?=$ev['id']?>/submit" class="inline">
              <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
              <button type="submit" class="btn btn-ghost btn-sm btn-icon text-blue-500" title="Ajukan ke Admin" data-confirm="Ajukan event ini ke Admin untuk persetujuan?"><i data-lucide="send" class="w-3.5 h-3.5"></i></button>
            </form>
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
    <p class="text-xs text-slate-500"><?=$paging['offset']+1?>–<?=min($paging['offset']+$paging['per_page'],$paging['total'])?> dari <?=$paging['total']?> event</p>
    <div class="flex gap-1">
      <?php if($paging['has_prev']): ?><a href="?<?=http_build_query(array_merge($_GET,['page'=>$paging['current']-1]))?>" class="btn btn-secondary btn-sm">← Prev</a><?php endif; ?>
      <span class="btn btn-secondary btn-sm cursor-default"><?=$paging['current']?>/<?=$paging['total_pages']?></span>
      <?php if($paging['has_next']): ?><a href="?<?=http_build_query(array_merge($_GET,['page'=>$paging['current']+1]))?>" class="btn btn-secondary btn-sm">Next →</a><?php endif; ?>
    </div>
  </div>
  <?php endif; ?>
</div>
<?php endif; ?>

<?php layout_close(); ?>