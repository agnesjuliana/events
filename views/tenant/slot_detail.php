<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_tenant('slots');
flash_banner($flash??null);
?>
<div class="mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
  <div>
    <a href="<?=BASE_URL?>/tenant/slots" class="text-sm text-slate-400 hover:text-indigo-500 flex items-center gap-1 w-fit">
      <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke Slot Saya
    </a>
    <h2 class="page-title mt-2"><?=e($pageTitle??'Detail Slot')?></h2>
  </div>
  <a href="<?=BASE_URL?>/tenant/events/<?=$reg['event_id']?>" class="btn btn-secondary btn-sm">
    Lihat Event <i data-lucide="external-link" class="w-3.5 h-3.5 ml-1"></i>
  </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  
  <!-- Visual Slot Badge -->
  <div class="lg:col-span-1">
    <div class="card p-6 flex flex-col items-center justify-center text-center">
      <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-4">Nomor Slot Anda</p>
      <div class="w-32 h-32 bg-indigo-50 dark:bg-indigo-900/30 rounded-2xl flex items-center justify-center border-2 border-indigo-200 dark:border-indigo-800 shadow-inner">
        <span class="font-bold text-5xl text-indigo-600 dark:text-indigo-400">
          <?=e($slot['slot_label'] ?: $slot['slot_number'])?>
        </span>
      </div>
      <div class="mt-6">
        <span class="badge badge-emerald py-1 px-3 text-sm">
          <i data-lucide="check-circle-2" class="w-4 h-4 mr-1.5"></i> Dikonfirmasi
        </span>
      </div>
      <p class="text-xs text-slate-400 mt-4 max-w-[200px]">Slot ini telah resmi ditetapkan untuk organisasi Anda pada event tersebut.</p>
    </div>
  </div>

  <!-- Detail Information -->
  <div class="lg:col-span-2 space-y-6">
    <div class="card p-0 overflow-hidden">
      <div class="p-4 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/50">
        <h3 class="font-semibold text-sm">Informasi Spesifikasi Slot</h3>
      </div>
      <div class="p-5 space-y-4">
        
        <div class="flex items-start gap-4">
          <div class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center shrink-0 mt-1">
            <i data-lucide="maximize" class="w-5 h-5 text-slate-500"></i>
          </div>
          <div>
            <p class="text-xs text-slate-500">Dimensi Lapak</p>
            <p class="font-medium text-slate-800 dark:text-slate-200">
              <?= $slot['slot_width'] && $slot['slot_long'] ? $slot['slot_width'] . ' meter x ' . $slot['slot_long'] . ' meter' : 'Tidak ditentukan (TBD)' ?>
            </p>
            <?php if($slot['slot_width'] && $slot['slot_long']): ?>
            <p class="text-[11px] text-slate-400 mt-0.5">Total luas: <?=$slot['slot_width']*$slot['slot_long']?> m²</p>
            <?php endif; ?>
          </div>
        </div>

        <div class="flex items-start gap-4">
          <div class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center shrink-0 mt-1">
            <i data-lucide="map-pin" class="w-5 h-5 text-slate-500"></i>
          </div>
          <div>
            <p class="text-xs text-slate-500">Lokasi Event</p>
            <p class="font-medium text-slate-800 dark:text-slate-200"><?=e($slot['event_name'])?></p>
            <p class="text-[11px] text-slate-400 mt-0.5">Diselenggarakan pada <?=formatDate($slot['event_start']??'', 'd M Y')?></p>
          </div>
        </div>

      </div>
    </div>

    <!-- Organizer Notes / Assignment Info -->
    <div class="card bg-blue-50/50 dark:bg-blue-900/10 border-blue-100 dark:border-blue-900/50">
      <div class="flex items-start gap-3">
        <i data-lucide="info" class="w-5 h-5 text-blue-500 mt-0.5"></i>
        <div>
          <h4 class="font-medium text-sm text-blue-800 dark:text-blue-300">Catatan Penugasan</h4>
          <p class="text-xs text-blue-600/80 dark:text-blue-400/80 mt-1 leading-relaxed">
            Harap memperhatikan batas area slot Anda saat event berlangsung. Penempatan fasilitas tambahan seperti meja, kursi, atau banner promosi harus berada di dalam dimensi yang telah ditentukan di atas agar tidak mengganggu jalur pengunjung dan tenant lainnya.
          </p>
        </div>
      </div>
    </div>

  </div>
</div>

<?php layout_close(); ?>