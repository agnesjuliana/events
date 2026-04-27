<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_tenant('registrations');
flash_banner($flash??null);
?>
<div class="mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
  <div>
    <h2 class="page-title"><?=e($pageTitle??'Pendaftaran Saya')?></h2>
    <p class="text-sm text-slate-500 mt-1">Daftar event yang Anda ikuti dan status pendaftarannya.</p>
  </div>
  <a href="<?=BASE_URL?>/tenant/events" class="btn btn-primary btn-sm">
    <i data-lucide="calendar-plus" class="w-4 h-4"></i> Cari Event
  </a>
</div>

<div class="card p-0 overflow-hidden">
  <div class="p-4 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/50 flex gap-2">
    <a href="?status=" class="badge <?=!($status??'')?'badge-indigo':'badge-gray'?>">Semua</a>
    <a href="?status=PENDING" class="badge <?=($status??'')==='PENDING'?'badge-blue':'badge-gray'?>">Menunggu</a>
    <a href="?status=APPROVED" class="badge <?=($status??'')==='APPROVED'?'badge-emerald':'badge-gray'?>">Disetujui</a>
    <a href="?status=REJECTED" class="badge <?=($status??'')==='REJECTED'?'badge-red':'badge-gray'?>">Ditolak</a>
  </div>

  <?php if(empty($registrations)): ?>
  <div class="empty-state py-16">
    <i data-lucide="clipboard-list" class="empty-state-icon"></i>
    <p class="font-medium">Belum ada pendaftaran</p>
    <p class="text-xs text-slate-400 mt-1">Anda belum mendaftar ke event manapun.</p>
  </div>
  <?php else: ?>
  <div class="overflow-x-auto">
    <table class="data-table">
      <thead>
        <tr>
          <th>Event</th>
          <th>Tanggal Daftar</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($registrations as $reg): ?>
        <tr>
          <td>
            <p class="font-medium text-sm text-slate-800 dark:text-slate-200"><?=e($reg['event_name']??'Event')?></p>
            <p class="text-[10px] text-slate-500 mt-0.5">Mulai: <?=formatDate($reg['event_start']??'')?></p>
          </td>
          <td class="text-sm text-slate-600 dark:text-slate-400">
            <?=formatDate($reg['registered_at'])?>
          </td>
          <td>
            <?php
              $color = 'gray';
              if($reg['registration_status'] === 'APPROVED') $color = 'emerald';
              elseif($reg['registration_status'] === 'PENDING') $color = 'blue';
              elseif($reg['registration_status'] === 'REJECTED') $color = 'red';
            ?>
            <span class="badge badge-<?=$color?>"><?=REG_STATUS_LABELS[$reg['registration_status']] ?? $reg['registration_status']?></span>
          </td>
          <td>
            <div class="flex gap-1">
              <a href="<?=BASE_URL?>/tenant/registrations/<?=$reg['id']?>" class="btn btn-primary btn-xs">Detail</a>
              <?php if($reg['registration_status'] === 'PENDING'): ?>
                <form method="POST" action="<?=BASE_URL?>/tenant/registrations/<?=$reg['id']?>/cancel" class="inline" onsubmit="return confirm('Batalkan pendaftaran ini?')">
                  <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
                  <button type="submit" class="btn btn-ghost btn-xs text-red-500">Batalkan</button>
                </form>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  
  <?php if(isset($paging) && $paging['total_pages']>1): ?>
  <div class="p-4 border-t border-slate-100 dark:border-slate-800 flex justify-center">
    <div class="flex gap-1">
      <?php for($i=1; $i<=$paging['total_pages']; $i++): ?>
        <a href="?status=<?=e($status)?>&page=<?=$i?>" class="btn btn-sm <?= $i===$paging['current_page'] ? 'btn-primary' : 'btn-ghost' ?>"><?=$i?></a>
      <?php endfor; ?>
    </div>
  </div>
  <?php endif; ?>

  <?php endif; ?>
</div>

<?php layout_close(); ?>