<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_tenant('history');
flash_banner($flash??null);
?>
<div class="mb-5">
  <h2 class="page-title"><?=e($pageTitle??'Riwayat Event')?></h2>
  <p class="text-sm text-slate-500 mt-1">Arsip event yang telah selesai atau dibatalkan beserta rekam jejak kepesertaan Anda.</p>
</div>

<div class="card p-0 overflow-hidden">
  <?php if(empty($history)): ?>
  <div class="empty-state py-16">
    <i data-lucide="history" class="empty-state-icon"></i>
    <p class="font-medium text-slate-700 dark:text-slate-300">Belum ada riwayat event</p>
    <p class="text-xs text-slate-400 mt-1 max-w-sm text-center">Riwayat akan muncul setelah event yang Anda ikuti telah selesai atau jika dibatalkan.</p>
  </div>
  <?php else: ?>
  <div class="overflow-x-auto">
    <table class="data-table">
      <thead>
        <tr>
          <th>Nama Event</th>
          <th>Tanggal Event</th>
          <th>Status Pendaftaran</th>
          <th>Status Akhir Event</th>
          <th>Kehadiran</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($history as $item): ?>
        <tr>
          <td>
            <p class="font-medium text-sm text-slate-800 dark:text-slate-200"><?=e($item['name'])?></p>
            <p class="text-[10px] text-slate-500 mt-0.5">Daftar pd: <?=formatDate($item['registered_at'], 'd M Y')?></p>
          </td>
          <td class="text-sm text-slate-600 dark:text-slate-400">
            <?=formatDate($item['event_start'], 'd M Y')?>
          </td>
          <td>
            <?php
              $rColor = 'gray';
              if($item['registration_status'] === 'APPROVED') $rColor = 'emerald';
              elseif($item['registration_status'] === 'REJECTED') $rColor = 'red';
              elseif($item['registration_status'] === 'CANCELLED') $rColor = 'slate';
            ?>
            <span class="badge badge-<?=$rColor?>">
              <?=REG_STATUS_LABELS[$item['registration_status']] ?? $item['registration_status']?>
            </span>
          </td>
          <td>
            <?php if($item['status'] === 'COMPLETED'): ?>
              <span class="badge badge-blue"><i data-lucide="check-check" class="w-3 h-3 mr-1"></i> Selesai</span>
            <?php elseif($item['status'] === 'CANCELLED'): ?>
              <span class="badge badge-red"><i data-lucide="ban" class="w-3 h-3 mr-1"></i> Dibatalkan</span>
            <?php endif; ?>
          </td>
          <td>
            <?php if($item['attendance_status']): ?>
              <?php
                $aColor = 'gray';
                if($item['attendance_status'] === 'PRESENT') $aColor = 'emerald';
                elseif($item['attendance_status'] === 'ABSENT') $aColor = 'red';
                elseif($item['attendance_status'] === 'LATE') $aColor = 'amber';
                elseif($item['attendance_status'] === 'EXCUSED') $aColor = 'blue';
              ?>
              <span class="badge badge-<?=$aColor?>">
                <?=ATTEND_STATUS_LABELS[$item['attendance_status']] ?? $item['attendance_status']?>
              </span>
            <?php else: ?>
              <span class="text-xs text-slate-400 italic">-</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<?php layout_close(); ?>