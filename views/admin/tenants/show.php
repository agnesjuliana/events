<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_admin('tenants');
?>
<div class="mb-5">
  <a href="<?=BASE_URL?>/admin/tenants" class="text-sm text-slate-400 hover:text-indigo-500 flex items-center gap-1"><i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke Daftar Tenant</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

  <!-- Tenant Info Card -->
  <div class="lg:col-span-1 space-y-4">
    <div class="card text-center">
      <div class="w-16 h-16 rounded-2xl bg-orange-100 dark:bg-orange-900/40 flex items-center justify-center text-orange-600 font-bold text-2xl mx-auto mb-3">
        <?=strtoupper(substr($tenant['organization_name'],0,1))?>
      </div>
      <h2 class="font-bold text-lg"><?=e($tenant['organization_name'])?></h2>
      <p class="text-slate-400 text-sm"><?=e($tenant['business_type']??'Tenant UMKM')?></p>
      <div class="mt-3"><?=status_badge_html($tenant['registration_status'])?></div>
    </div>
    <div class="card space-y-3">
      <h3 class="font-semibold text-sm border-b border-slate-100 dark:border-slate-700 pb-2">Informasi</h3>
      <?php $info=[['label'=>'Penanggung Jawab','value'=>$tenant['name'],'icon'=>'user'],['label'=>'Email','value'=>$tenant['email'],'icon'=>'mail'],['label'=>'Telepon','value'=>$tenant['contact_phone'],'icon'=>'phone'],['label'=>'Alamat','value'=>$tenant['address'],'icon'=>'map-pin'],['label'=>'Tgl Daftar','value'=>formatDate($tenant['registered_at']),'icon'=>'calendar']];
      foreach($info as $item): ?>
      <div class="flex items-start gap-2.5">
        <i data-lucide="<?=$item['icon']?>" class="w-4 h-4 text-slate-400 mt-0.5 flex-shrink-0"></i>
        <div><p class="text-xs text-slate-400"><?=$item['label']?></p><p class="text-sm font-medium"><?=e($item['value']??'-')?></p></div>
      </div>
      <?php endforeach; ?>

      <?php if($tenant['approved_by']): ?>
      <div class="pt-2 border-t border-slate-100 dark:border-slate-700">
        <?php $approver=Database::fetch("SELECT name FROM users WHERE id=?",[$tenant['approved_by']]);?>
        <p class="text-xs text-slate-400">Ditinjau oleh: <?=e($approver['name']??'-')?></p>
        <p class="text-xs text-slate-400">Pada: <?=formatDate($tenant['approved_at'])?></p>
        <?php if($tenant['rejection_reason']): ?>
        <div class="mt-2 p-2 bg-red-50 dark:bg-red-950/40 rounded-lg">
          <p class="text-xs text-red-600">Alasan penolakan: <?=e($tenant['rejection_reason'])?></p>
        </div>
        <?php endif; ?>
      </div>
      <?php endif; ?>
    </div>

    <!-- Actions -->
    <?php if($tenant['registration_status']==='PENDING'): ?>
    <div class="card space-y-2">
      <h3 class="font-semibold text-sm">Tindakan</h3>
      <form method="POST" action="<?=BASE_URL?>/admin/tenants/<?=$tenant['id']?>/approve">
        <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
        <button type="submit" class="w-full btn btn-success btn-sm justify-center" data-confirm="Setujui tenant ini?">
          <i data-lucide="check-circle" class="w-4 h-4"></i> Setujui Tenant
        </button>
      </form>
      <button onclick="openModal('modal-reject')" class="w-full btn btn-danger btn-sm justify-center">
        <i data-lucide="x-circle" class="w-4 h-4"></i> Tolak Tenant
      </button>
      <?php reject_modal('modal-reject',BASE_URL.'/admin/tenants/'.$tenant['id'].'/reject','Alasan Penolakan Tenant'); ?>
    </div>
    <?php endif; ?>
  </div>

  <!-- Documents + Registrations -->
  <div class="lg:col-span-2 space-y-5">
    <!-- Documents -->
    <div class="card">
      <h3 class="font-semibold mb-3">Dokumen</h3>
      <?php if(empty($documents)): ?>
      <div class="empty-state py-8"><i data-lucide="file-x" class="empty-state-icon"></i><p class="text-sm">Tidak ada dokumen</p></div>
      <?php else: ?>
      <div class="space-y-2">
        <?php foreach($documents as $doc): $db=statusBadge($doc['verified_status']); ?>
        <div class="flex items-center gap-3 p-3 border border-slate-100 dark:border-slate-700 rounded-xl">
          <div class="w-9 h-9 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center flex-shrink-0">
            <i data-lucide="file" class="w-4 h-4 text-indigo-600"></i>
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-sm font-medium"><?=e($doc['document_name']??DOC_TYPE_LABELS[$doc['document_type']]??$doc['document_type'])?></p>
            <p class="text-xs text-slate-400"><?=e(DOC_TYPE_LABELS[$doc['document_type']]??$doc['document_type'])?> · <?=formatDate($doc['created_at'])?></p>
          </div>
          <span class="badge badge-<?=$db['color']?>"><?=$db['label']?></span>
          <a href="<?=e($doc['file_url'])?>" target="_blank" class="btn btn-ghost btn-sm btn-icon" title="Lihat"><i data-lucide="external-link" class="w-3.5 h-3.5"></i></a>
          <a href="<?=BASE_URL?>/admin/documents/<?=$doc['id']?>" class="btn btn-secondary btn-sm">Verifikasi</a>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>

    <!-- Recent Registrations -->
    <div class="card">
      <div class="flex items-center justify-between mb-3">
        <h3 class="font-semibold">Riwayat Pendaftaran</h3>
        <a href="<?=BASE_URL?>/admin/registrations?tenant_id=<?=$tenant['id']?>" class="text-xs text-indigo-500 hover:underline">Lihat semua</a>
      </div>
      <?php if(empty($registrations)): ?>
      <div class="empty-state py-6"><p class="text-sm">Belum ada pendaftaran</p></div>
      <?php else: ?>
      <div class="overflow-x-auto -mx-6">
        <table class="data-table">
          <thead><tr><th>Event</th><th>Status</th><th>Tgl Daftar</th></tr></thead>
          <tbody>
          <?php foreach($registrations as $r): ?>
          <tr>
            <td><a href="<?=BASE_URL?>/admin/registrations/<?=$r['id']?>" class="text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:underline"><?=e($r['event_name']??'-')?></a></td>
            <td><?=status_badge_html($r['registration_status'])?></td>
            <td class="text-xs text-slate-400"><?=formatDate($r['registered_at'])?></td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php layout_close(); ?>
