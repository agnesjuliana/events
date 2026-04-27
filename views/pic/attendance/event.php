<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_pic('attendance');
flash_banner($flash??null);
$presentCount=count(array_filter($attendances??[],fn($a)=>$a['attendance_status']==='PRESENT'));
$rate=count($approvedRegs??[])>0?round($presentCount/count($approvedRegs)*100):0;
?>
<div class="mb-5 flex items-center justify-between">
  <div>
    <a href="<?=BASE_URL?>/pic/attendance" class="text-sm text-slate-400 hover:text-emerald-500 flex items-center gap-1 w-fit"><i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali</a>
    <h2 class="page-title mt-1"><?=e($pageTitle??'Absensi Event')?></h2>
  </div>
  <div class="text-right">
    <p class="text-3xl font-bold text-emerald-600"><?=$rate?>%</p>
    <p class="text-xs text-slate-400">tingkat kehadiran</p>
  </div>
</div>

<!-- Summary Card -->
<div class="card mb-5">
  <div class="grid grid-cols-4 divide-x divide-slate-100 dark:divide-slate-700 -mx-6 px-0">
    <?php
    $abs=['PRESENT'=>['label'=>'Hadir','color'=>'emerald','icon'=>'check-circle'],
          'ABSENT'=>['label'=>'Tidak Hadir','color'=>'red','icon'=>'x-circle'],
          'LATE'=>['label'=>'Terlambat','color'=>'yellow','icon'=>'clock'],
          'EXCUSED'=>['label'=>'Izin','color'=>'blue','icon'=>'file-text']];
    foreach($abs as $status=>$cfg):
      $cnt=count(array_filter($attendances??[],fn($a)=>$a['attendance_status']===$status));
    ?>
    <div class="text-center py-3">
      <p class="text-2xl font-bold text-<?=$cfg['color']?>-600 dark:text-<?=$cfg['color']?>-400"><?=$cnt?></p>
      <p class="text-xs text-slate-400 mt-0.5"><?=$cfg['label']?></p>
    </div>
    <?php endforeach; ?>
  </div>
  <div class="w-full h-2.5 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden mt-4">
    <div class="h-full bg-emerald-500 rounded-full" style="width:<?=$rate?>%"></div>
  </div>
</div>

<!-- Table -->
<div class="card p-0 overflow-hidden">
  <?php if(empty($approvedRegs)): ?>
  <div class="empty-state py-12"><i data-lucide="users" class="empty-state-icon"></i><p>Tidak ada peserta terdaftar</p></div>
  <?php else: ?>
  <div class="overflow-x-auto">
    <table class="data-table">
      <thead><tr><th>#</th><th>Tenant</th><th>Status</th><th>Check-In</th><th>Catatan</th><th>Aksi</th></tr></thead>
      <tbody>
      <?php
      $attLookup=[];
      foreach($attendances??[] as $a) $attLookup[$a['event_registration_id']]=$a;
      foreach($approvedRegs as $i=>$r):
        $att=$attLookup[$r['id']]??null;
      ?>
      <tr>
        <td class="text-slate-400 text-xs"><?=$i+1?></td>
        <td>
          <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-full bg-orange-100 dark:bg-orange-900/40 text-orange-600 font-bold text-xs flex items-center justify-center"><?=strtoupper(substr($r['organization_name'],0,1))?></div>
            <div>
              <p class="font-medium text-sm"><?=e($r['organization_name'])?></p>
              <p class="text-xs text-slate-400"><?=e($r['tenant_user_name']??'')?></p>
            </div>
          </div>
        </td>
        <td>
          <?php if($att): $ab=statusBadge($att['attendance_status']); ?>
          <span class="badge badge-<?=$ab['color']?>"><?=$ab['label']?></span>
          <?php else: ?><span class="badge badge-gray">Belum</span><?php endif; ?>
        </td>
        <td class="text-xs text-slate-400"><?=$att?timeAgo($att['checked_in_at']):'-'?></td>
        <td class="text-xs text-slate-500 max-w-32 truncate"><?=e($att['notes']??'-')?></td>
        <td>
          <?php if(!$att): ?>
          <button onclick="openModal('ci-<?=$r['id']?>')" class="btn btn-primary btn-sm"><i data-lucide="scan-line" class="w-3.5 h-3.5"></i> Check-In</button>
          <div id="ci-<?=$r['id']?>" class="modal-overlay">
            <div class="modal-box p-6">
              <h3 class="font-semibold mb-1">Check-In: <?=e($r['organization_name'])?></h3>
              <form method="POST" action="<?=BASE_URL?>/pic/attendance/checkin/<?=$r['id']?>">
                <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
                <div class="mb-3 mt-3">
                  <label class="form-label text-xs">Status Kehadiran</label>
                  <select name="status" class="form-select text-sm py-1.5">
                    <option value="PRESENT">✓ Hadir</option>
                    <option value="LATE">⏰ Terlambat</option>
                    <option value="EXCUSED">📋 Izin</option>
                    <option value="ABSENT">✗ Tidak Hadir</option>
                  </select>
                </div>
                <div class="mb-4">
                  <label class="form-label text-xs">Catatan (opsional)</label>
                  <input type="text" name="notes" class="form-input text-sm py-1.5" placeholder="Keterangan tambahan">
                </div>
                <div class="flex gap-2 justify-end">
                  <button type="button" onclick="closeModal('ci-<?=$r['id']?>')" class="btn btn-secondary btn-sm">Batal</button>
                  <button type="submit" class="btn btn-primary btn-sm"><i data-lucide="check" class="w-4 h-4"></i> Simpan</button>
                </div>
              </form>
            </div>
          </div>
          <?php else: ?>
          <span class="text-xs text-slate-400">Tercatat</span>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<?php layout_close(); ?>