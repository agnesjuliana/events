<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_admin('attendance');
flash_banner($flash??null);
?>
<div class="mb-5 flex items-center justify-between">
  <div>
    <a href="<?=BASE_URL?>/admin/attendance" class="text-sm text-slate-400 hover:text-indigo-500 flex items-center gap-1 w-fit"><i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali</a>
    <h2 class="page-title mt-1"><?=e($pageTitle??'Absensi')?></h2>
  </div>
  <div class="text-right">
    <p class="text-2xl font-bold text-indigo-600"><?=$rate?>%</p>
    <p class="text-xs text-slate-400">tingkat kehadiran</p>
  </div>
</div>

<!-- Progress bar -->
<div class="card mb-5">
  <div class="flex items-center justify-between mb-2">
    <p class="text-sm font-medium">Kehadiran</p>
    <p class="text-sm text-slate-400"><?=count($attendances)?> dari <?=count($approvedRegs)?> peserta</p>
  </div>
  <div class="w-full h-3 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
    <div class="h-full bg-indigo-500 rounded-full transition-all" style="width:<?=$rate?>%"></div>
  </div>
  <div class="flex gap-4 mt-3 text-xs">
    <span class="flex items-center gap-1.5 text-green-600"><span class="w-2.5 h-2.5 rounded-full bg-green-500 inline-block"></span>Hadir: <?=count(array_filter($attendances,fn($a)=>$a['attendance_status']==='PRESENT'))?></span>
    <span class="flex items-center gap-1.5 text-red-500"><span class="w-2.5 h-2.5 rounded-full bg-red-400 inline-block"></span>Tidak Hadir: <?=count(array_filter($attendances,fn($a)=>$a['attendance_status']==='ABSENT'))?></span>
    <span class="flex items-center gap-1.5 text-amber-500"><span class="w-2.5 h-2.5 rounded-full bg-amber-400 inline-block"></span>Terlambat: <?=count(array_filter($attendances,fn($a)=>$a['attendance_status']==='LATE'))?></span>
    <span class="flex items-center gap-1.5 text-blue-500"><span class="w-2.5 h-2.5 rounded-full bg-blue-400 inline-block"></span>Izin: <?=count(array_filter($attendances,fn($a)=>$a['attendance_status']==='EXCUSED'))?></span>
  </div>
</div>

<!-- Attendance Table -->
<div class="card p-0 overflow-hidden">
  <?php if(empty($approvedRegs)): ?>
  <div class="empty-state py-12"><i data-lucide="users" class="empty-state-icon"></i><p>Tidak ada peserta terdaftar</p></div>
  <?php else: ?>
  <div class="overflow-x-auto">
    <table class="data-table">
      <thead>
        <tr><th>#</th><th>Tenant</th><th>Status Absensi</th><th>Check-In</th><th>Catatan</th><th>Aksi</th></tr>
      </thead>
      <tbody>
      <?php
      // Build a lookup from reg_id => attendance
      $attLookup=[];
      foreach($attendances as $a) $attLookup[$a['event_registration_id']]=$a;

      foreach($approvedRegs as $i=>$r):
        $att=$attLookup[$r['id']]??null;
      ?>
      <tr>
        <td class="text-slate-400 text-xs"><?=$i+1?></td>
        <td>
          <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-full bg-orange-100 flex items-center justify-center text-orange-600 font-bold text-xs flex-shrink-0">
              <?=strtoupper(substr($r['organization_name'],0,1))?>
            </div>
            <div>
              <p class="font-medium text-sm"><?=e($r['organization_name'])?></p>
              <p class="text-xs text-slate-400"><?=e($r['tenant_user_name']??'')?></p>
            </div>
          </div>
        </td>
        <td>
          <?php if($att): $ab=statusBadge($att['attendance_status']); ?>
          <span class="badge badge-<?=$ab['color']?>"><?=$ab['label']?></span>
          <?php else: ?>
          <span class="badge badge-gray">Belum Check-In</span>
          <?php endif; ?>
        </td>
        <td class="text-xs text-slate-400">
          <?=$att?formatDate($att['checked_in_at'],'d M Y H:i'):'-'?>
        </td>
        <td class="text-xs text-slate-500 max-w-32 truncate"><?=e($att['notes']??'-')?></td>
        <td>
          <?php if(!$att): ?>
          <button onclick="openModal('checkin-<?=$r['id']?>')" class="btn btn-primary btn-sm">
            <i data-lucide="scan-line" class="w-3.5 h-3.5"></i> Check-In
          </button>
          <!-- Check-In Modal -->
          <div id="checkin-<?=$r['id']?>" class="modal-overlay">
            <div class="modal-box p-6">
              <h3 class="font-semibold mb-1">Check-In: <?=e($r['organization_name'])?></h3>
              <form method="POST" action="<?=BASE_URL?>/admin/attendance/checkin/<?=$r['id']?>">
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
                  <input type="text" name="notes" class="form-input text-sm py-1.5" placeholder="cth. datang pukul 10:30">
                </div>
                <div class="flex gap-2 justify-end">
                  <button type="button" onclick="closeModal('checkin-<?=$r['id']?>')" class="btn btn-secondary btn-sm">Batal</button>
                  <button type="submit" class="btn btn-primary btn-sm"><i data-lucide="check" class="w-4 h-4"></i> Simpan</button>
                </div>
              </form>
            </div>
          </div>
          <?php else: ?>
          <span class="text-xs text-slate-400">Sudah Dicatat</span>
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