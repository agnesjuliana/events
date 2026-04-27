<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_tenant('attendance');
flash_banner($flash??null);
?>
<div class="mb-5">
  <h2 class="page-title"><?=e($pageTitle??'Absensi Saya')?></h2>
  <p class="text-sm text-slate-500 mt-1">Catatan kehadiran Anda pada event yang telah atau sedang berlangsung.</p>
</div>

<div class="card p-0 overflow-hidden">
  <?php if(empty($attendances)): ?>
  <div class="empty-state py-16">
    <i data-lucide="calendar-check-2" class="empty-state-icon"></i>
    <p class="font-medium text-slate-700 dark:text-slate-300">Belum ada catatan absensi</p>
    <p class="text-xs text-slate-400 mt-1">Organizer akan mencatat kehadiran Anda saat event berlangsung.</p>
  </div>
  <?php else: ?>
  <div class="overflow-x-auto">
    <table class="data-table">
      <thead>
        <tr>
          <th>Event</th>
          <th>Tanggal & Waktu Check-in</th>
          <th>Status Kehadiran</th>
          <th>Catatan</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($attendances as $att): ?>
        <tr>
          <td>
            <p class="font-medium text-sm text-slate-800 dark:text-slate-200"><?=e($att['event_name'])?></p>
            <p class="text-[10px] text-slate-500 mt-0.5">Mulai: <?=formatDate($att['event_start']??'', 'd M Y')?></p>
          </td>
          <td>
            <div class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-400">
              <i data-lucide="clock" class="w-4 h-4"></i>
              <?=formatDate($att['checked_in_at'], 'd M Y H:i')?>
            </div>
          </td>
          <td>
            <?php
              $color = 'gray';
              $icon = 'help-circle';
              if($att['attendance_status'] === 'PRESENT') { $color = 'emerald'; $icon = 'check-circle'; }
              elseif($att['attendance_status'] === 'ABSENT') { $color = 'red'; $icon = 'x-circle'; }
              elseif($att['attendance_status'] === 'LATE') { $color = 'amber'; $icon = 'alert-circle'; }
              elseif($att['attendance_status'] === 'EXCUSED') { $color = 'blue'; $icon = 'info'; }
            ?>
            <span class="badge badge-<?=$color?> flex items-center gap-1 w-fit">
              <i data-lucide="<?=$icon?>" class="w-3.5 h-3.5"></i>
              <?=ATTEND_STATUS_LABELS[$att['attendance_status']] ?? $att['attendance_status']?>
            </span>
          </td>
          <td class="text-sm text-slate-600 dark:text-slate-400 max-w-[200px] truncate" title="<?=e($att['notes']??'')?>">
            <?=e($att['notes']?:'-')?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<?php layout_close(); ?>