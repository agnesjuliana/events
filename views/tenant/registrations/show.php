<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_tenant('registrations');
flash_banner($flash??null);
?>
<div class="mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
  <div>
    <a href="<?=BASE_URL?>/tenant/registrations" class="text-sm text-slate-400 hover:text-indigo-500 flex items-center gap-1 w-fit">
      <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke Pendaftaran Saya
    </a>
    <h2 class="page-title mt-2"><?=e($pageTitle??'Detail Pendaftaran')?></h2>
    <p class="text-sm text-slate-500 mt-1">Status dan kelengkapan pendaftaran Anda untuk event <strong><?=e($reg['event_name']??'')?></strong>.</p>
  </div>
  
  <?php if($reg['registration_status'] === 'PENDING'): ?>
    <form method="POST" action="<?=BASE_URL?>/tenant/registrations/<?=$reg['id']?>/cancel" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pendaftaran ini?')">
      <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
      <button type="submit" class="btn btn-ghost text-red-500 btn-sm">Batalkan Pendaftaran</button>
    </form>
  <?php endif; ?>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  
  <!-- Sidebar Status -->
  <div class="lg:col-span-1 space-y-4">
    <div class="card p-5">
      <h3 class="font-semibold text-sm mb-4">Status Pendaftaran</h3>
      
      <?php if($reg['registration_status'] === 'APPROVED'): ?>
        <div class="flex items-center gap-3 bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400 p-3 rounded-lg border border-emerald-100 dark:border-emerald-800">
          <i data-lucide="check-circle-2" class="w-8 h-8"></i>
          <div>
            <p class="font-bold">Disetujui</p>
            <p class="text-xs">Selamat bergabung di event ini!</p>
          </div>
        </div>
      <?php elseif($reg['registration_status'] === 'REJECTED'): ?>
        <div class="flex items-center gap-3 bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-400 p-3 rounded-lg border border-red-100 dark:border-red-800">
          <i data-lucide="x-circle" class="w-8 h-8"></i>
          <div>
            <p class="font-bold">Ditolak</p>
            <p class="text-xs">Pendaftaran tidak dapat diterima.</p>
          </div>
        </div>
        <?php if($reg['rejection_reason']): ?>
          <div class="mt-3 text-xs bg-red-50 dark:bg-red-900/10 p-3 rounded-lg text-red-600">
            <span class="font-semibold block mb-1">Alasan Penolakan:</span>
            <?=e($reg['rejection_reason'])?>
          </div>
        <?php endif; ?>
      <?php elseif($reg['registration_status'] === 'CANCELLED'): ?>
        <div class="flex items-center gap-3 bg-slate-50 dark:bg-slate-900/20 text-slate-700 dark:text-slate-400 p-3 rounded-lg border border-slate-200 dark:border-slate-800">
          <i data-lucide="slash" class="w-8 h-8"></i>
          <div>
            <p class="font-bold">Dibatalkan</p>
            <p class="text-xs">Pendaftaran telah dibatalkan.</p>
          </div>
        </div>
      <?php else: ?>
        <div class="flex items-center gap-3 bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-400 p-3 rounded-lg border border-blue-100 dark:border-blue-800">
          <i data-lucide="clock" class="w-8 h-8"></i>
          <div>
            <p class="font-bold">Menunggu Review</p>
            <p class="text-xs">Menunggu persetujuan organizer.</p>
          </div>
        </div>
      <?php endif; ?>
      
      <div class="mt-6 pt-5 border-t border-slate-100 dark:border-slate-800 space-y-3">
        <div class="flex items-start gap-2">
          <i data-lucide="calendar-clock" class="w-4 h-4 text-slate-400 mt-0.5"></i>
          <div>
            <p class="text-xs text-slate-500 font-medium">Waktu Daftar</p>
            <p class="text-sm font-medium"><?=formatDate($reg['registered_at'])?></p>
          </div>
        </div>
        <div class="flex items-start gap-2">
          <i data-lucide="info" class="w-4 h-4 text-slate-400 mt-0.5"></i>
          <div>
            <p class="text-xs text-slate-500 font-medium">Catatan (Optional)</p>
            <p class="text-sm font-medium"><?=e($reg['notes']?:'-')?></p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Content -->
  <div class="lg:col-span-2 space-y-6">
    
    <!-- Info Event -->
    <div class="card p-0 overflow-hidden">
      <div class="p-4 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/50">
        <h3 class="font-semibold text-sm">Informasi Event</h3>
      </div>
      <div class="p-5">
        <p class="text-lg font-bold text-slate-800 dark:text-slate-200"><?=e($reg['event_name'])?></p>
        <div class="mt-4 grid grid-cols-2 gap-4 text-sm">
          <div>
            <p class="text-slate-500 text-xs">Tanggal Mulai</p>
            <p class="font-medium"><?=formatDate($reg['event_start']??'', 'd M Y H:i')?></p>
          </div>
          <div>
            <p class="text-slate-500 text-xs">Tanggal Selesai</p>
            <p class="font-medium"><?=formatDate($reg['event_end']??'', 'd M Y H:i')?></p>
          </div>
        </div>
        <div class="mt-4">
          <a href="<?=BASE_URL?>/tenant/events/<?=$reg['event_id']?>" class="text-indigo-600 text-sm hover:underline flex items-center gap-1">
            Lihat Detail Event <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
          </a>
        </div>
      </div>
    </div>

    <!-- Dokumen -->
    <div class="card p-0 overflow-hidden">
      <div class="p-4 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/50">
        <h3 class="font-semibold text-sm">Dokumen Terlampir</h3>
      </div>
      <div class="p-0">
        <?php if(empty($documents)): ?>
          <div class="p-6 text-center text-slate-500 text-sm">
            Tidak ada dokumen yang dilampirkan.
          </div>
        <?php else: ?>
          <ul class="divide-y divide-slate-100 dark:divide-slate-800">
            <?php foreach($documents as $doc): ?>
              <li class="p-4 flex items-center justify-between hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 bg-indigo-50 dark:bg-indigo-900/30 rounded flex items-center justify-center">
                    <i data-lucide="file-text" class="w-5 h-5 text-indigo-600 dark:text-indigo-400"></i>
                  </div>
                  <div>
                    <p class="text-sm font-medium text-slate-800 dark:text-slate-200"><?=e($doc['document_name'])?></p>
                    <p class="text-xs text-slate-500"><?=DOC_TYPE_LABELS[$doc['document_type']] ?? $doc['document_type']?></p>
                  </div>
                </div>
                <a href="<?=BASE_URL?><?=e($doc['file_url'])?>" target="_blank" class="btn btn-ghost btn-sm btn-icon">
                  <i data-lucide="external-link" class="w-4 h-4 text-slate-400"></i>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
    </div>

    <!-- Slot Assignment -->
    <div class="card p-0 overflow-hidden">
      <div class="p-4 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/50">
        <h3 class="font-semibold text-sm">Penugasan Slot</h3>
      </div>
      <div class="p-0">
        <?php if($reg['registration_status'] !== 'APPROVED'): ?>
          <div class="p-6 text-center text-slate-500 text-sm flex flex-col items-center">
            <i data-lucide="lock" class="w-8 h-8 text-slate-300 mb-2"></i>
            Slot akan ditetapkan setelah pendaftaran Anda disetujui.
          </div>
        <?php elseif(empty($slots)): ?>
          <div class="p-6 text-center text-slate-500 text-sm flex flex-col items-center">
            <i data-lucide="clock" class="w-8 h-8 text-slate-300 mb-2"></i>
            Menunggu organizer untuk menetapkan slot Anda.
          </div>
        <?php else: ?>
          <ul class="divide-y divide-slate-100 dark:divide-slate-800">
            <?php foreach($slots as $slot): ?>
              <li class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 bg-emerald-100 dark:bg-emerald-900/30 rounded flex items-center justify-center">
                    <span class="font-bold text-emerald-700 dark:text-emerald-400 text-sm"><?=e($slot['slot_number'])?></span>
                  </div>
                  <div>
                    <p class="text-sm font-medium text-slate-800 dark:text-slate-200">
                      Slot <?=e($slot['slot_label'] ?: '#'.$slot['slot_number'])?>
                    </p>
                    <p class="text-xs text-slate-500">
                      Dimensi: <?= $slot['slot_width'] && $slot['slot_long'] ? $slot['slot_width'].'x'.$slot['slot_long'].' m' : 'TBD' ?>
                    </p>
                  </div>
                </div>
                <div>
                  <span class="badge badge-emerald">Dikonfirmasi</span>
                </div>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
    </div>

  </div>
</div>

<?php layout_close(); ?>