<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_tenant('slots');
flash_banner($flash??null);
?>
<div class="mb-6">
  <h2 class="page-title"><?=e($pageTitle??'Slot Saya')?></h2>
  <p class="text-sm text-slate-500 mt-1">Daftar slot booth/lapak yang telah dikonfirmasi dan ditugaskan kepada Anda.</p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
  <?php if(empty($slots)): ?>
    <div class="col-span-full card py-16 flex flex-col items-center justify-center text-center">
      <div class="w-16 h-16 bg-slate-50 dark:bg-slate-800 rounded-full flex items-center justify-center mb-3">
        <i data-lucide="layout-grid" class="w-8 h-8 text-slate-300 dark:text-slate-600"></i>
      </div>
      <p class="font-medium text-slate-700 dark:text-slate-300">Belum ada slot yang ditugaskan</p>
      <p class="text-sm text-slate-500 mt-1 max-w-sm">Anda akan mendapatkan slot setelah pendaftaran event disetujui dan organizer mengatur penempatannya.</p>
    </div>
  <?php else: ?>
    <?php foreach($slots as $slot): ?>
      <div class="card p-0 overflow-hidden flex flex-col hover:shadow-md transition-shadow">
        <div class="p-5 flex items-start gap-4 flex-1">
          <div class="w-14 h-14 bg-indigo-50 dark:bg-indigo-900/30 rounded-xl flex items-center justify-center shrink-0 border border-indigo-100 dark:border-indigo-800">
            <span class="font-bold text-xl text-indigo-600 dark:text-indigo-400">
              <?=e($slot['slot_label'] ?: $slot['slot_number'])?>
            </span>
          </div>
          <div class="min-w-0">
            <h3 class="font-semibold text-slate-800 dark:text-slate-200 truncate" title="<?=e($slot['event_name'])?>">
              <?=e($slot['event_name'])?>
            </h3>
            <p class="text-xs text-slate-500 mt-1 flex items-center gap-1.5">
              <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
              <?=formatDate($slot['event_start']??'', 'd M Y')?>
            </p>
            <p class="text-xs text-slate-500 mt-1 flex items-center gap-1.5">
              <i data-lucide="maximize" class="w-3.5 h-3.5"></i>
              <?= $slot['slot_width'] && $slot['slot_long'] ? $slot['slot_width'].'x'.$slot['slot_long'].' meter' : 'Dimensi TBD' ?>
            </p>
          </div>
        </div>
        <div class="bg-slate-50 dark:bg-slate-800/50 p-3 border-t border-slate-100 dark:border-slate-800 flex justify-between items-center">
          <span class="badge badge-emerald flex items-center gap-1">
            <i data-lucide="check" class="w-3 h-3"></i> Dikonfirmasi
          </span>
          <a href="<?=BASE_URL?>/tenant/slots/<?=$slot['id']?>" class="text-xs font-medium text-indigo-600 hover:text-indigo-700 flex items-center gap-1">
            Lihat Detail <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
          </a>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<?php layout_close(); ?>