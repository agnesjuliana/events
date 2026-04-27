<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_pic('event-slots');
flash_banner($flash??null);
?>
<div class="mb-5 flex items-center justify-between">
  <div>
    <h2 class="page-title mt-1"><?=e($pageTitle??'Pilih Event')?></h2>
    <p class="text-sm text-slate-500">Pilih event untuk mengelola pemetaan dan pembuatan slot.</p>
  </div>
</div>

<div class="card p-0 overflow-hidden">
  <?php if(empty($events)): ?>
  <div class="empty-state py-16">
    <i data-lucide="calendar" class="empty-state-icon"></i>
    <p class="font-medium">Tidak ada event aktif</p>
    <p class="text-xs text-slate-400 mt-1">Anda harus memiliki event berstatus APPROVED atau ONGOING untuk mengelola slot.</p>
    <a href="<?=BASE_URL?>/pic/events/create" class="btn btn-primary btn-sm mt-4">Buat Event</a>
  </div>
  <?php else: ?>
  <div class="overflow-x-auto">
    <table class="data-table">
      <thead><tr><th>Nama Event</th><th>Tanggal Mulai</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
      <?php foreach($events as $e): ?>
      <tr>
        <td class="font-medium text-slate-700"><?=e($e['name'])?></td>
        <td class="text-sm"><?=formatDate($e['event_start'])?></td>
        <td>
          <span class="badge badge-<?= $e['status']==='APPROVED' ? 'emerald' : 'blue' ?>">
            <?=e($e['status'])?>
          </span>
        </td>
        <td>
          <a href="<?=BASE_URL?>/pic/event-slots/<?=$e['id']?>" class="btn btn-primary btn-sm">
            Kelola Slot <i data-lucide="arrow-right" class="w-3.5 h-3.5 ml-1"></i>
          </a>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<?php layout_close(); ?>
