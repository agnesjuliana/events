<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_admin('events');
flash_banner($flash??null);
$b=statusBadge($event['status']);
$slotCounts??=['total'=>0,'booked'=>0];
?>
<div class="mb-5 flex items-center gap-2">
  <a href="<?=BASE_URL?>/admin/events" class="text-sm text-slate-400 hover:text-indigo-500 flex items-center gap-1"><i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali</a>
  <span class="text-slate-300 dark:text-slate-600">/</span>
  <span class="text-sm text-slate-500"><?=e(truncate($event['name'],40))?></span>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

  <!-- Left: Event Info -->
  <div class="lg:col-span-1 space-y-4">

    <!-- Banner -->
    <?php if($event['banner_url']): ?>
    <div class="card p-0 overflow-hidden">
      <img src="<?=e($event['banner_url'])?>" alt="Banner" class="w-full h-40 object-cover">
    </div>
    <?php endif; ?>

    <!-- Status + Actions -->
    <div class="card space-y-3">
      <div class="flex items-center justify-between">
        <h3 class="font-semibold text-sm">Status Event</h3>
        <span class="badge badge-<?=$b['color']?>"><?=$b['label']?></span>
      </div>

      <?php if($event['status']==='PENDING_APPROVAL'): ?>
      <form method="POST" action="<?=BASE_URL?>/admin/events/<?=$event['id']?>/approve">
        <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
        <button type="submit" class="w-full btn btn-success btn-sm justify-center" data-confirm="Setujui event ini?">
          <i data-lucide="check-circle" class="w-4 h-4"></i> Setujui Event
        </button>
      </form>
      <button onclick="openModal('modal-reject')" class="w-full btn btn-danger btn-sm justify-center">
        <i data-lucide="x-circle" class="w-4 h-4"></i> Tolak Event
      </button>
      <?php reject_modal('modal-reject',BASE_URL.'/admin/events/'.$event['id'].'/reject','Alasan Penolakan Event'); ?>
      <?php endif; ?>

      <?php if($event['rejection_reason']): ?>
      <div class="p-3 bg-red-50 dark:bg-red-950/40 rounded-xl border border-red-200 dark:border-red-800">
        <p class="text-xs font-medium text-red-700 dark:text-red-300 mb-1">Alasan Penolakan:</p>
        <p class="text-xs text-red-600 dark:text-red-400"><?=e($event['rejection_reason'])?></p>
      </div>
      <?php endif; ?>

      <div class="pt-1">
        <form method="POST" action="<?=BASE_URL?>/admin/events/<?=$event['id']?>/delete">
          <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
          <button type="submit" class="w-full btn btn-ghost btn-sm text-red-500 justify-center" data-confirm="Hapus event ini? Aksi tidak dapat dibatalkan.">
            <i data-lucide="trash-2" class="w-4 h-4"></i> Hapus Event
          </button>
        </form>
      </div>
    </div>

    <!-- Details -->
    <div class="card space-y-3">
      <h3 class="font-semibold text-sm border-b border-slate-100 dark:border-slate-700 pb-2">Informasi Event</h3>
      <?php $details=[
        ['icon'=>'user-check','label'=>'Organizer','val'=>$event['organizer_name']??'-'],
        ['icon'=>'map-pin','label'=>'Venue','val'=>$event['venue_name']??$event['external_venue_name']??'Venue Eksternal'],
        ['icon'=>'calendar','label'=>'Mulai','val'=>formatDate($event['event_start'],'d M Y H:i')],
        ['icon'=>'calendar-x','label'=>'Selesai','val'=>formatDate($event['event_end'],'d M Y H:i')],
        ['icon'=>'clock','label'=>'Deadline Daftar','val'=>$event['registration_deadline']?formatDate($event['registration_deadline'],'d M Y H:i'):'-'],
        ['icon'=>'users','label'=>'Kapasitas','val'=>number_format($event['capacity']??0).' orang'],
      ];
      foreach($details as $d): ?>
      <div class="flex items-start gap-2.5">
        <i data-lucide="<?=$d['icon']?>" class="w-4 h-4 text-slate-400 mt-0.5 flex-shrink-0"></i>
        <div><p class="text-[11px] text-slate-400 uppercase tracking-wide"><?=$d['label']?></p>
          <p class="text-sm font-medium text-slate-700 dark:text-slate-200"><?=e($d['val'])?></p></div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Slot Stats -->
    <div class="card">
      <h3 class="font-semibold text-sm mb-3">Slot</h3>
      <div class="flex items-end gap-4 mb-2">
        <div><p class="text-3xl font-bold text-indigo-600 dark:text-indigo-400"><?=$slotCounts['booked']?></p><p class="text-xs text-slate-400">Terisi</p></div>
        <div><p class="text-3xl font-bold text-slate-300 dark:text-slate-600"><?=$slotCounts['total']?></p><p class="text-xs text-slate-400">Total</p></div>
      </div>
      <?php if($slotCounts['total']>0): $pct=round($slotCounts['booked']/$slotCounts['total']*100); ?>
      <div class="w-full h-2 bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden">
        <div class="h-full bg-indigo-500 rounded-full transition-all" style="width:<?=$pct?>%"></div>
      </div>
      <p class="text-xs text-slate-400 mt-1"><?=$pct?>% terisi</p>
      <?php endif; ?>
      <a href="<?=BASE_URL?>/admin/event-slots/<?=$event['id']?>" class="btn btn-secondary btn-sm w-full justify-center mt-3">
        <i data-lucide="grid" class="w-4 h-4"></i> Kelola Slot
      </a>
    </div>
  </div>

  <!-- Right: Description + Registrations -->
  <div class="lg:col-span-2 space-y-5">

    <!-- Description -->
    <?php if($event['description']): ?>
    <div class="card">
      <h3 class="font-semibold mb-2">Deskripsi</h3>
      <div class="prose prose-sm dark:prose-invert max-w-none text-slate-600 dark:text-slate-300 text-sm leading-relaxed"><?=nl2br(e($event['description']))?></div>
    </div>
    <?php endif; ?>

    <!-- Registrations -->
    <div class="card">
      <div class="flex items-center justify-between mb-4">
        <h3 class="font-semibold">Pendaftaran</h3>
        <a href="<?=BASE_URL?>/admin/registrations?event_id=<?=$event['id']?>" class="text-xs text-indigo-500 hover:underline">Lihat semua →</a>
      </div>
      <?php if(empty($registrations)): ?>
      <div class="empty-state py-8"><i data-lucide="inbox" class="empty-state-icon"></i><p class="text-sm">Belum ada pendaftaran</p></div>
      <?php else: ?>
      <div class="overflow-x-auto -mx-6">
        <table class="data-table">
          <thead><tr><th>Tenant</th><th>Status</th><th>Tgl Daftar</th><th>Aksi</th></tr></thead>
          <tbody>
          <?php foreach($registrations as $r): $rb=statusBadge($r['registration_status']); ?>
          <tr>
            <td>
              <p class="font-medium text-sm"><?=e($r['organization_name']??'-')?></p>
              <p class="text-xs text-slate-400"><?=e($r['tenant_user_name']??'')?></p>
            </td>
            <td><span class="badge badge-<?=$rb['color']?>"><?=$rb['label']?></span></td>
            <td class="text-xs text-slate-400 whitespace-nowrap"><?=formatDate($r['registered_at'])?></td>
            <td>
              <div class="flex gap-1">
                <a href="<?=BASE_URL?>/admin/registrations/<?=$r['id']?>" class="btn btn-ghost btn-sm btn-icon"><i data-lucide="eye" class="w-3.5 h-3.5"></i></a>
                <?php if($r['registration_status']==='PENDING'): ?>
                <form method="POST" action="<?=BASE_URL?>/admin/registrations/<?=$r['id']?>/approve" class="inline">
                  <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
                  <button type="submit" class="btn btn-ghost btn-sm btn-icon text-green-500" data-confirm="Setujui pendaftaran ini?"><i data-lucide="check" class="w-3.5 h-3.5"></i></button>
                </form>
                <?php endif; ?>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </div>

    <!-- Slots Preview -->
    <?php if(!empty($slots)): ?>
    <div class="card">
      <div class="flex items-center justify-between mb-3">
        <h3 class="font-semibold">Slot Event</h3>
        <a href="<?=BASE_URL?>/admin/event-slots/<?=$event['id']?>" class="text-xs text-indigo-500 hover:underline">Kelola slot →</a>
      </div>
      <div class="grid grid-cols-4 sm:grid-cols-6 lg:grid-cols-8 gap-1.5">
        <?php foreach(array_slice($slots,0,32) as $sl): ?>
        <div class="aspect-square rounded-lg flex items-center justify-center text-xs font-bold <?=$sl['is_booked']?'bg-indigo-100 dark:bg-indigo-900/40 text-indigo-600':'bg-slate-100 dark:bg-slate-700 text-slate-500'?>"
             title="Slot #<?=$sl['slot_number']?> <?=$sl['is_booked']?'(Terisi)':'(Tersedia)'?>">
          <?=$sl['slot_number']?>
        </div>
        <?php endforeach; ?>
        <?php if(count($slots)>32): ?>
        <div class="aspect-square rounded-lg bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-xs text-slate-400">+<?=count($slots)-32?></div>
        <?php endif; ?>
      </div>
      <div class="flex gap-3 mt-3 text-xs text-slate-400">
        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-indigo-100 dark:bg-indigo-900/40 inline-block"></span>Terisi</span>
        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-slate-100 dark:bg-slate-700 inline-block"></span>Tersedia</span>
      </div>
    </div>
    <?php endif; ?>

  </div>
</div>

<?php layout_close(); ?>