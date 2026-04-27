<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_admin('registrations');
flash_banner($flash??null);
$rb=statusBadge($reg['registration_status']);
?>
<div class="mb-5 flex items-center gap-2">
  <a href="<?=BASE_URL?>/admin/registrations" class="text-sm text-slate-400 hover:text-indigo-500 flex items-center gap-1"><i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

  <!-- Left: Summary Card -->
  <div class="space-y-4">
    <div class="card">
      <div class="flex items-center justify-between mb-4">
        <h3 class="font-semibold">Status Pendaftaran</h3>
        <span class="badge badge-<?=$rb['color']?>"><?=$rb['label']?></span>
      </div>
      <div class="space-y-3">
        <?php $info=[
          ['icon'=>'building','label'=>'Tenant','val'=>$reg['organization_name']??'-'],
          ['icon'=>'calendar','label'=>'Event','val'=>$reg['event_name']??'-'],
          ['icon'=>'clock','label'=>'Tgl Daftar','val'=>formatDate($reg['registered_at'],'d M Y H:i')],
          ['icon'=>'user-check','label'=>'Disetujui oleh','val'=>$reg['approved_by_name']??'-'],
          ['icon'=>'calendar-check','label'=>'Tgl Disetujui','val'=>$reg['approved_at']?formatDate($reg['approved_at'],'d M Y H:i'):'-'],
        ];
        foreach($info as $d): ?>
        <div class="flex items-start gap-2.5">
          <i data-lucide="<?=$d['icon']?>" class="w-4 h-4 text-slate-400 mt-0.5 flex-shrink-0"></i>
          <div><p class="text-[11px] text-slate-400"><?=$d['label']?></p><p class="text-sm font-medium"><?=e($d['val'])?></p></div>
        </div>
        <?php endforeach; ?>
        <?php if($reg['notes']): ?>
        <div class="p-3 bg-slate-50 dark:bg-slate-700 rounded-xl">
          <p class="text-xs text-slate-400 mb-1">Catatan Tenant:</p>
          <p class="text-sm text-slate-600 dark:text-slate-300"><?=e($reg['notes'])?></p>
        </div>
        <?php endif; ?>
        <?php if($reg['rejection_reason']): ?>
        <div class="p-3 bg-red-50 dark:bg-red-950/40 rounded-xl border border-red-200 dark:border-red-800">
          <p class="text-xs text-red-600 font-medium mb-1">Alasan Penolakan:</p>
          <p class="text-sm text-red-600"><?=e($reg['rejection_reason'])?></p>
        </div>
        <?php endif; ?>
      </div>

      <!-- Actions -->
      <?php if($reg['registration_status']==='PENDING'): ?>
      <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-700 space-y-2">
        <form method="POST" action="<?=BASE_URL?>/admin/registrations/<?=$reg['id']?>/approve">
          <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
          <button type="submit" class="w-full btn btn-success btn-sm justify-center" data-confirm="Setujui pendaftaran ini?">
            <i data-lucide="check-circle" class="w-4 h-4"></i> Setujui Pendaftaran
          </button>
        </form>
        <button onclick="openModal('modal-reject')" class="w-full btn btn-danger btn-sm justify-center">
          <i data-lucide="x-circle" class="w-4 h-4"></i> Tolak Pendaftaran
        </button>
        <?php reject_modal('modal-reject',BASE_URL.'/admin/registrations/'.$reg['id'].'/reject'); ?>
      </div>
      <?php endif; ?>

      <?php if($reg['registration_status']==='APPROVED'): ?>
      <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-700">
        <a href="<?=BASE_URL?>/admin/slot-assignments/<?=$reg['id']?>" class="w-full btn btn-primary btn-sm justify-center">
          <i data-lucide="grid" class="w-4 h-4"></i> Tetapkan Slot
        </a>
      </div>
      <?php endif; ?>
    </div>

    <!-- Attendance -->
    <?php if($attendance): ?>
    <div class="card">
      <h3 class="font-semibold text-sm mb-3">Absensi</h3>
      <?php $ab=statusBadge($attendance['attendance_status']); ?>
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-full <?=$attendance['attendance_status']==='PRESENT'?'bg-green-100 text-green-600':'bg-red-100 text-red-500'?> flex items-center justify-center">
          <i data-lucide="<?=$attendance['attendance_status']==='PRESENT'?'check':'x'?>" class="w-5 h-5"></i>
        </div>
        <div>
          <span class="badge badge-<?=$ab['color']?>"><?=$ab['label']?></span>
          <p class="text-xs text-slate-400 mt-0.5"><?=formatDate($attendance['checked_in_at'],'d M Y H:i')?></p>
        </div>
      </div>
    </div>
    <?php endif; ?>
  </div>

  <!-- Right: Documents + Slots -->
  <div class="lg:col-span-2 space-y-5">

    <!-- Documents -->
    <div class="card">
      <div class="flex items-center justify-between mb-3">
        <h3 class="font-semibold">Dokumen</h3>
        <span class="text-xs text-slate-400"><?=count($documents)?> dokumen</span>
      </div>
      <?php if(empty($documents)): ?>
      <div class="empty-state py-6"><i data-lucide="file-x" class="empty-state-icon w-8 h-8"></i><p class="text-sm">Tidak ada dokumen</p></div>
      <?php else: ?>
      <div class="space-y-2">
        <?php foreach($documents as $doc): $db=statusBadge($doc['verified_status']); ?>
        <div class="flex items-center gap-3 p-3 border border-slate-100 dark:border-slate-700 rounded-xl">
          <div class="w-8 h-8 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center flex-shrink-0">
            <i data-lucide="file-text" class="w-4 h-4 text-indigo-600"></i>
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-sm font-medium truncate"><?=e($doc['document_name']??$doc['document_type'])?></p>
            <p class="text-xs text-slate-400"><?=isset(DOC_TYPE_LABELS[$doc['document_type']])?DOC_TYPE_LABELS[$doc['document_type']]:$doc['document_type']?> · <?=formatDate($doc['created_at'])?></p>
          </div>
          <span class="badge badge-<?=$db['color']?>"><?=$db['label']?></span>
          <a href="<?=e($doc['file_url'])?>" target="_blank" class="btn btn-ghost btn-sm btn-icon" title="Buka dokumen"><i data-lucide="external-link" class="w-3.5 h-3.5"></i></a>
          <a href="<?=BASE_URL?>/admin/documents/<?=$doc['id']?>" class="btn btn-secondary btn-sm">Tinjau</a>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>

    <!-- Assigned Slots -->
    <div class="card">
      <div class="flex items-center justify-between mb-3">
        <h3 class="font-semibold">Slot Ditetapkan</h3>
        <a href="<?=BASE_URL?>/admin/slot-assignments/<?=$reg['id']?>" class="btn btn-primary btn-sm"><i data-lucide="plus" class="w-4 h-4"></i> Tetapkan Slot</a>
      </div>
      <?php if(empty($slots)): ?>
      <div class="empty-state py-6"><i data-lucide="grid" class="empty-state-icon w-8 h-8"></i><p class="text-sm">Belum ada slot ditetapkan</p></div>
      <?php else: ?>
      <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
        <?php foreach($slots as $sl): ?>
        <div class="p-3 rounded-xl border border-indigo-200 dark:border-indigo-800 bg-indigo-50 dark:bg-indigo-950/30">
          <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-indigo-500 text-white flex items-center justify-center font-bold text-sm"><?=$sl['slot_number']?></div>
            <div>
              <p class="text-xs font-medium text-indigo-700 dark:text-indigo-300"><?=e($sl['slot_label']??'Slot #'.$sl['slot_number'])?></p>
              <?php if($sl['slot_width']||$sl['slot_long']): ?>
              <p class="text-[11px] text-indigo-400"><?=$sl['slot_width']?>×<?=$sl['slot_long']?> m</p>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php layout_close(); ?>