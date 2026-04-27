<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_pic('events');
flash_banner($flash??null);
$b=statusBadge($event['status']);
$sc=$slotCounts??['total'=>0,'booked'=>0];
?>
<div class="mb-5 flex items-center gap-2">
  <a href="<?=BASE_URL?>/pic/events" class="text-sm text-slate-400 hover:text-emerald-500 flex items-center gap-1 w-fit"><i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali</a>
  <span class="text-slate-300 dark:text-slate-600">/</span>
  <span class="text-sm text-slate-500 truncate max-w-xs"><?=e($event['name'])?></span>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

  <!-- Left Panel -->
  <div class="space-y-4">

    <?php if($event['banner_url']): ?>
    <div class="card p-0 overflow-hidden"><img src="<?=e($event['banner_url'])?>" alt="banner" class="w-full h-40 object-cover"></div>
    <?php endif; ?>

    <!-- Status + Actions -->
    <div class="card space-y-3">
      <div class="flex items-center justify-between">
        <h3 class="font-semibold text-sm">Status</h3>
        <span class="badge badge-<?=$b['color']?>"><?=$b['label']?></span>
      </div>

      <?php if($event['status']==='DRAFT'): ?>
      <a href="<?=BASE_URL?>/pic/events/<?=$event['id']?>/edit" class="w-full btn btn-secondary btn-sm justify-center"><i data-lucide="pencil" class="w-4 h-4"></i> Edit Event</a>
      <form method="POST" action="<?=BASE_URL?>/pic/events/<?=$event['id']?>/submit">
        <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
        <button type="submit" class="w-full btn btn-primary btn-sm justify-center" data-confirm="Ajukan event ini ke Admin Disporapar untuk persetujuan?">
          <i data-lucide="send" class="w-4 h-4"></i> Ajukan ke Admin
        </button>
      </form>
      <?php elseif($event['status']==='REJECTED'): ?>
      <div class="p-3 bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-800 rounded-xl">
        <p class="text-xs font-medium text-red-700 dark:text-red-300 mb-1">Alasan Penolakan:</p>
        <p class="text-xs text-red-600"><?=e($event['rejection_reason']??'-')?></p>
      </div>
      <a href="<?=BASE_URL?>/pic/events/<?=$event['id']?>/edit" class="w-full btn btn-primary btn-sm justify-center"><i data-lucide="pencil" class="w-4 h-4"></i> Edit & Ajukan Ulang</a>
      <?php elseif($event['status']==='APPROVED'): ?>
      <a href="<?=BASE_URL?>/pic/event-slots/<?=$event['id']?>" class="w-full btn btn-primary btn-sm justify-center"><i data-lucide="grid" class="w-4 h-4"></i> Kelola Slot</a>
      <a href="<?=BASE_URL?>/pic/registrations?event_id=<?=$event['id']?>" class="w-full btn btn-secondary btn-sm justify-center"><i data-lucide="clipboard-list" class="w-4 h-4"></i> Lihat Pendaftaran</a>
      <?php endif; ?>

      <?php if(in_array($event['status'],['DRAFT','PENDING_APPROVAL'])): ?>
      <form method="POST" action="<?=BASE_URL?>/pic/events/<?=$event['id']?>/cancel">
        <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
        <button type="submit" class="w-full btn btn-ghost btn-sm text-red-400 justify-center" data-confirm="Batalkan event ini?"><i data-lucide="x-circle" class="w-4 h-4"></i> Batalkan</button>
      </form>
      <?php endif; ?>
    </div>

    <!-- Info Card -->
    <div class="card space-y-3">
      <h3 class="font-semibold text-sm border-b border-slate-100 dark:border-slate-700 pb-2">Detail Event</h3>
      <?php $info=[
        ['icon'=>'map-pin','label'=>'Venue','val'=>$event['venue_name']??$event['external_venue_name']??'Venue Eksternal'],
        ['icon'=>'calendar','label'=>'Mulai','val'=>formatDate($event['event_start'],'d M Y H:i')],
        ['icon'=>'calendar-x','label'=>'Selesai','val'=>formatDate($event['event_end'],'d M Y H:i')],
        ['icon'=>'clock','label'=>'Deadline Daftar','val'=>$event['registration_deadline']?formatDate($event['registration_deadline'],'d M Y H:i'):'-'],
        ['icon'=>'users','label'=>'Kapasitas','val'=>number_format($event['capacity']??0).' orang'],
      ];
      foreach($info as $d): ?>
      <div class="flex items-start gap-2.5">
        <i data-lucide="<?=$d['icon']?>" class="w-4 h-4 text-slate-400 mt-0.5 flex-shrink-0"></i>
        <div><p class="text-[11px] text-slate-400"><?=$d['label']?></p><p class="text-sm font-medium"><?=e($d['val'])?></p></div>
      </div>
      <?php endforeach;?>
    </div>

    <!-- Slot Stats -->
    <div class="card">
      <div class="flex items-center justify-between mb-3">
        <h3 class="font-semibold text-sm">Slot</h3>
        <?php if($event['status']==='APPROVED'): ?>
        <a href="<?=BASE_URL?>/pic/event-slots/<?=$event['id']?>" class="text-xs text-emerald-500 hover:underline">Kelola →</a>
        <?php endif; ?>
      </div>
      <div class="flex items-end gap-4 mb-2">
        <div><p class="text-3xl font-bold text-emerald-600"><?=$sc['booked']?></p><p class="text-xs text-slate-400">Terisi</p></div>
        <div><p class="text-3xl font-bold text-slate-300 dark:text-slate-600"><?=$sc['total']?></p><p class="text-xs text-slate-400">Total</p></div>
      </div>
      <?php if($sc['total']>0): $pct=round($sc['booked']/$sc['total']*100); ?>
      <div class="w-full h-2 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
        <div class="h-full bg-emerald-500 rounded-full" style="width:<?=$pct?>%"></div>
      </div>
      <p class="text-xs text-slate-400 mt-1"><?=$pct?>% slot terisi</p>
      <?php elseif($event['status']==='APPROVED'): ?>
      <p class="text-xs text-slate-400">Belum ada slot. <a href="<?=BASE_URL?>/pic/event-slots/<?=$event['id']?>" class="text-emerald-500 hover:underline">Tambah slot →</a></p>
      <?php else: ?>
      <p class="text-xs text-slate-400">Slot dapat ditambahkan setelah event disetujui</p>
      <?php endif; ?>
    </div>
  </div>

  <!-- Right Panel -->
  <div class="lg:col-span-2 space-y-5">

    <?php if($event['description']): ?>
    <div class="card">
      <h3 class="font-semibold mb-3">Deskripsi</h3>
      <div class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed"><?=nl2br(e($event['description']))?></div>
    </div>
    <?php endif; ?>

    <!-- Registrations -->
    <div class="card">
      <div class="flex items-center justify-between mb-4">
        <h3 class="font-semibold">Pendaftaran Masuk</h3>
        <a href="<?=BASE_URL?>/pic/registrations?event_id=<?=$event['id']?>" class="text-xs text-emerald-500 hover:underline">Lihat semua →</a>
      </div>
      <?php if(empty($registrations)): ?>
      <div class="empty-state py-8"><i data-lucide="inbox" class="empty-state-icon"></i><p class="text-sm">Belum ada pendaftaran masuk</p></div>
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
            <td class="text-xs text-slate-400"><?=formatDate($r['registered_at'])?></td>
            <td>
              <div class="flex gap-1">
                <a href="<?=BASE_URL?>/pic/registrations/<?=$r['id']?>" class="btn btn-ghost btn-sm btn-icon"><i data-lucide="eye" class="w-3.5 h-3.5"></i></a>
                <?php if($r['registration_status']==='PENDING'): ?>
                <form method="POST" action="<?=BASE_URL?>/pic/registrations/<?=$r['id']?>/approve" class="inline">
                  <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
                  <button type="submit" class="btn btn-ghost btn-sm btn-icon text-green-500" data-confirm="Setujui pendaftaran ini?"><i data-lucide="check" class="w-3.5 h-3.5"></i></button>
                </form>
                <button onclick="openModal('reject-<?=$r['id']?>')" class="btn btn-ghost btn-sm btn-icon text-red-400"><i data-lucide="x" class="w-3.5 h-3.5"></i></button>
                <?php reject_modal('reject-'.$r['id'],BASE_URL.'/pic/registrations/'.$r['id'].'/reject'); ?>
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

    <!-- Slot Grid Preview -->
    <?php if(!empty($slots)): ?>
    <div class="card">
      <div class="flex items-center justify-between mb-3">
        <h3 class="font-semibold">Peta Slot</h3>
        <a href="<?=BASE_URL?>/pic/event-slots/<?=$event['id']?>" class="btn btn-secondary btn-sm"><i data-lucide="grid" class="w-4 h-4"></i> Kelola Slot</a>
      </div>
      <div class="grid grid-cols-6 sm:grid-cols-8 lg:grid-cols-10 gap-1.5">
        <?php foreach(array_slice($slots,0,40) as $sl): ?>
        <div title="Slot #<?=$sl['slot_number']?> <?=$sl['is_booked']?'(Terisi)':'(Tersedia)'?>"
             class="aspect-square rounded-lg flex items-center justify-center text-xs font-bold cursor-default
             <?=$sl['is_booked']?'bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700':'bg-slate-100 dark:bg-slate-700 text-slate-400'?>">
          <?=$sl['slot_number']?>
        </div>
        <?php endforeach; ?>
        <?php if(count($slots)>40): ?>
        <div class="aspect-square rounded-lg bg-slate-50 dark:bg-slate-800 flex items-center justify-center text-[10px] text-slate-400">+<?=count($slots)-40?></div>
        <?php endif; ?>
      </div>
      <div class="flex gap-3 mt-2 text-[11px] text-slate-400">
        <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded bg-emerald-100 inline-block"></span>Terisi</span>
        <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded bg-slate-100 inline-block"></span>Tersedia</span>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php layout_close(); ?>