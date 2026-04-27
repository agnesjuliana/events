<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_pic('slot-assignments');
flash_banner($flash??null);
?>
<div class="mb-5">
  <a href="<?=BASE_URL?>/pic/slot-assignments" class="text-sm text-slate-400 hover:text-emerald-500 flex items-center gap-1 w-fit"><i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali</a>
  <h2 class="page-title mt-1">Tetapkan Slot</h2>
  <p class="text-sm text-slate-400">Tenant: <strong><?=e($reg['organization_name']??'-')?></strong> · Event: <strong><?=e($reg['event_name']??'-')?></strong></p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

  <!-- Slot Grid -->
  <div class="lg:col-span-2 space-y-4">
    <div class="card">
      <div class="flex items-center justify-between mb-4">
        <div>
          <h3 class="font-semibold">Pilih Slot</h3>
          <p class="text-xs text-slate-400 mt-0.5">Klik slot tersedia untuk menugaskan ke tenant ini</p>
        </div>
        <div class="flex gap-3 text-xs text-slate-400">
          <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-emerald-200 inline-block"></span>Dipilih / Ditetapkan</span>
          <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-slate-100 inline-block"></span>Tersedia</span>
          <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-red-100 inline-block"></span>Terpakai</span>
        </div>
      </div>

      <?php if(empty($eventSlots)): ?>
      <div class="empty-state py-10"><i data-lucide="grid" class="empty-state-icon"></i><p class="text-sm">Event ini belum memiliki slot</p>
        <a href="<?=BASE_URL?>/pic/event-slots/<?=$reg['event_id']?>" class="btn btn-primary btn-sm mt-3">Buat Slot →</a>
      </div>
      <?php else: ?>
      <form method="POST" action="<?=BASE_URL?>/pic/slot-assignments/<?=$reg['id']?>/store" id="slot-form">
        <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
        <div class="grid grid-cols-6 sm:grid-cols-8 lg:grid-cols-10 gap-1.5 mb-4">
          <?php foreach($eventSlots as $sl):
            $isAssigned=in_array($sl['id'],array_column($assignedSlots??[],'slot_id'));
            $isTakenByOther=$sl['is_booked'] && !$isAssigned;
          ?>
          <label title="<?=e($sl['slot_label']??'Slot #'.$sl['slot_number'])?>"
                 class="aspect-square rounded-lg flex items-center justify-center text-xs font-bold transition-all
                 <?=$isTakenByOther?'bg-red-100 dark:bg-red-950/40 text-red-400 cursor-not-allowed':'cursor-pointer hover:scale-105'?>
                 <?=$isAssigned?'bg-emerald-200 dark:bg-emerald-800 text-emerald-700 ring-2 ring-emerald-500':'bg-slate-100 dark:bg-slate-700 text-slate-500 hover:bg-emerald-100 hover:text-emerald-700'?>">
            <?php if(!$isTakenByOther): ?>
            <input type="checkbox" name="slot_ids[]" value="<?=$sl['id']?>" class="sr-only" <?=$isAssigned?'checked':''?> <?=$isTakenByOther?'disabled':''?>>
            <?php endif; ?>
            <?=$sl['slot_number']?>
          </label>
          <?php endforeach; ?>
        </div>
        <div class="flex gap-3">
          <button type="submit" class="btn btn-primary"><i data-lucide="save" class="w-4 h-4"></i> Simpan Penugasan</button>
          <a href="<?=BASE_URL?>/pic/slot-assignments" class="btn btn-secondary">Batal</a>
        </div>
      </form>

      <script>
      // Checkboxes handled via label click (sr-only pattern)
      document.querySelectorAll('#slot-form label').forEach(label => {
        const cb = label.querySelector('input[type="checkbox"]');
        if (!cb) return;
        label.addEventListener('click', () => {
          cb.checked = !cb.checked;
          label.classList.toggle('bg-emerald-200', cb.checked);
          label.classList.toggle('dark:bg-emerald-800', cb.checked);
          label.classList.toggle('text-emerald-700', cb.checked);
          label.classList.toggle('ring-2', cb.checked);
          label.classList.toggle('ring-emerald-500', cb.checked);
          label.classList.toggle('bg-slate-100', !cb.checked);
          label.classList.toggle('dark:bg-slate-700', !cb.checked);
          label.classList.toggle('text-slate-500', !cb.checked);
        });
      });
      </script>
      <?php endif; ?>
    </div>
  </div>

  <!-- Summary -->
  <div class="space-y-4">
    <div class="card">
      <h3 class="font-semibold text-sm mb-3">Tenant</h3>
      <div class="flex items-center gap-3 mb-3">
        <div class="w-10 h-10 rounded-full bg-orange-100 dark:bg-orange-900/40 text-orange-600 font-bold flex items-center justify-center">
          <?=strtoupper(substr($reg['organization_name'],0,1))?>
        </div>
        <div>
          <p class="font-medium text-sm"><?=e($reg['organization_name'])?></p>
          <p class="text-xs text-slate-400"><?=e($reg['tenant_user_name']??'')?></p>
        </div>
      </div>
      <div class="space-y-1.5 text-xs">
        <div class="flex justify-between"><span class="text-slate-400">Slot Ditetapkan</span><span class="font-medium text-emerald-600"><?=count($assignedSlots??[])?></span></div>
        <div class="flex justify-between"><span class="text-slate-400">Slot Tersedia</span><span class="font-medium"><?=count(array_filter($eventSlots??[],fn($s)=>!$s['is_booked']))+count($assignedSlots??[])?></span></div>
      </div>
    </div>

    <?php if(!empty($assignedSlots)): ?>
    <div class="card">
      <h3 class="font-semibold text-sm mb-2">Slot Terpilih</h3>
      <div class="flex flex-wrap gap-1.5">
        <?php foreach($assignedSlots as $as): ?>
        <span class="bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 text-xs font-medium px-2 py-1 rounded-lg">
          #<?=$as['slot_number']?> <?=e($as['slot_label']??'')?>
        </span>
        <?php endforeach; ?>
      </div>
      <form method="POST" action="<?=BASE_URL?>/pic/slot-assignments/<?=$reg['id']?>/cancel-all" class="mt-3">
        <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
        <button type="submit" class="btn btn-ghost btn-sm text-red-400 w-full justify-center" data-confirm="Batalkan semua penugasan slot?"><i data-lucide="trash-2" class="w-4 h-4"></i> Batalkan Semua</button>
      </form>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php layout_close(); ?>