<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_tenant('profile');
flash_banner($flash??null);
?>
<div class="mb-6">
  <h2 class="page-title"><?=e($pageTitle??'Profil Saya')?></h2>
  <p class="text-sm text-slate-500 mt-1">Kelola informasi organisasi dan kontak Anda.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  <!-- Sidebar Status Info -->
  <div class="lg:col-span-1 space-y-4">
    <div class="card p-5">
      <h3 class="font-semibold text-sm mb-4">Status Verifikasi</h3>
      <?php if($tenant['registration_status'] === 'APPROVED'): ?>
        <div class="flex items-center gap-3 bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400 p-3 rounded-lg border border-emerald-100 dark:border-emerald-800">
          <i data-lucide="check-circle-2" class="w-8 h-8"></i>
          <div>
            <p class="font-bold">Terverifikasi</p>
            <p class="text-xs">Akun Anda telah disetujui.</p>
          </div>
        </div>
      <?php elseif($tenant['registration_status'] === 'REJECTED'): ?>
        <div class="flex items-center gap-3 bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-400 p-3 rounded-lg border border-red-100 dark:border-red-800">
          <i data-lucide="x-circle" class="w-8 h-8"></i>
          <div>
            <p class="font-bold">Ditolak</p>
            <p class="text-xs">Pengajuan Anda ditolak.</p>
          </div>
        </div>
        <?php if($tenant['rejection_reason']): ?>
          <div class="mt-3 text-xs bg-red-50 dark:bg-red-900/10 p-3 rounded-lg text-red-600">
            <span class="font-semibold block mb-1">Alasan Penolakan:</span>
            <?=e($tenant['rejection_reason'])?>
          </div>
        <?php endif; ?>
      <?php else: ?>
        <div class="flex items-center gap-3 bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-400 p-3 rounded-lg border border-blue-100 dark:border-blue-800">
          <i data-lucide="clock" class="w-8 h-8"></i>
          <div>
            <p class="font-bold">Menunggu Verifikasi</p>
            <p class="text-xs">Admin sedang meninjau akun Anda.</p>
          </div>
        </div>
      <?php endif; ?>
      
      <div class="mt-6 pt-5 border-t border-slate-100 dark:border-slate-800 space-y-3">
        <div class="flex items-start gap-2">
          <i data-lucide="mail" class="w-4 h-4 text-slate-400 mt-0.5"></i>
          <div>
            <p class="text-xs text-slate-500 font-medium">Email Akun</p>
            <p class="text-sm font-medium"><?=e($user['email'])?></p>
          </div>
        </div>
        <div class="flex items-start gap-2">
          <i data-lucide="calendar" class="w-4 h-4 text-slate-400 mt-0.5"></i>
          <div>
            <p class="text-xs text-slate-500 font-medium">Bergabung Sejak</p>
            <p class="text-sm font-medium"><?=formatDate($tenant['created_at'])?></p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Form Edit Profile -->
  <div class="lg:col-span-2">
    <div class="card p-6">
      <form action="<?=BASE_URL?>/tenant/profile/update" method="POST" class="space-y-5">
        <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
        
        <div>
          <h3 class="font-semibold text-lg border-b border-slate-100 dark:border-slate-800 pb-2 mb-4">Informasi Organisasi</h3>
          <div class="space-y-4">
            <div>
              <label class="form-label">Nama Organisasi / Usaha <span class="text-red-500">*</span></label>
              <input type="text" name="org_name" class="form-input" value="<?=e($tenant['organization_name']??'')?>" required>
            </div>
            <div>
              <label class="form-label">Alamat Lengkap</label>
              <textarea name="address" class="form-input min-h-[100px]"><?=e($tenant['address']??'')?></textarea>
            </div>
          </div>
        </div>

        <div>
          <h3 class="font-semibold text-lg border-b border-slate-100 dark:border-slate-800 pb-2 mb-4 mt-6">Informasi Kontak</h3>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="form-label">Nama Kontak (PIC) <span class="text-red-500">*</span></label>
              <input type="text" name="name" class="form-input" value="<?=e($tenant['contact_person']??$user['name'])?>" required>
              <p class="form-hint">Nama ini juga digunakan untuk profil login.</p>
            </div>
            <div>
              <label class="form-label">Nomor Telepon / WhatsApp</label>
              <input type="tel" name="phone" class="form-input" value="<?=e($tenant['contact_phone']??'')?>">
            </div>
          </div>
        </div>

        <div class="pt-4 flex justify-end">
          <button type="submit" class="btn btn-primary">
            <i data-lucide="save" class="w-4 h-4"></i> Simpan Perubahan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php layout_close(); ?>