<?php require_once ROOT_PATH.'/components/layout/head.php'; require_once ROOT_PATH.'/components/layout/sidebar_admin.php'; require_once ROOT_PATH.'/components/layout/header.php'; ?>
<div class="flex h-screen overflow-hidden">
  <div id="main-content" class="flex-1 flex flex-col ml-0 lg:ml-64 transition-all duration-300 overflow-hidden">
    <main class="flex-1 overflow-y-auto pt-16"><div class="p-6 fade-in max-w-2xl">
      <div class="mb-6">
        <a href="<?=BASE_URL?>/admin/users" class="text-sm text-slate-400 hover:text-indigo-500 flex items-center gap-1"><i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke Pengguna</a>
        <h2 class="page-title mt-2">Tambah Pengguna</h2>
      </div>

      <?php if($flash): ?><div class="p-3.5 rounded-xl mb-5 <?=$flash['type']==='error'?'bg-red-50 border border-red-200 text-red-700':'bg-green-50 border border-green-200 text-green-700'?>" data-auto-dismiss="5000"><span class="text-sm"><?=$flash['message']?></span></div><?php endif; ?>

      <div class="card">
        <form method="POST" action="<?=BASE_URL?>/admin/users/store" class="space-y-5">
          <input type="hidden" name="_csrf" value="<?=csrfToken()?>">

          <div class="grid grid-cols-2 gap-4">
            <div class="col-span-2">
              <label class="form-label" for="name">Nama Lengkap <span class="text-red-500">*</span></label>
              <input type="text" name="name" id="name" required class="form-input" value="<?=e($_POST['name']??'')?>">
            </div>
            <div>
              <label class="form-label" for="email">Email <span class="text-red-500">*</span></label>
              <input type="email" name="email" id="email" required class="form-input" value="<?=e($_POST['email']??'')?>">
            </div>
            <div>
              <label class="form-label" for="phone">No. Telepon</label>
              <input type="tel" name="phone" id="phone" class="form-input" value="<?=e($_POST['phone']??'')?>">
            </div>
            <div>
              <label class="form-label" for="role">Role <span class="text-red-500">*</span></label>
              <select name="role" id="role" required class="form-select" onchange="toggleRoleFields(this.value)">
                <option value="">-- Pilih Role --</option>
                <option value="ADMIN" <?=($_POST['role']??'')==='ADMIN'?'selected':''?>>Admin</option>
                <option value="EVENT_ORGANIZER" <?=($_POST['role']??'')==='EVENT_ORGANIZER'?'selected':''?>>PIC Event</option>
                <option value="TENANT" <?=($_POST['role']??'')==='TENANT'?'selected':''?>>Tenant</option>
              </select>
            </div>
            <div>
              <label class="form-label" for="status">Status</label>
              <select name="status" id="status" class="form-select">
                <option value="ACTIVE">Aktif</option>
                <option value="INACTIVE">Nonaktif</option>
              </select>
            </div>
            <div id="org-fields" class="col-span-2 hidden space-y-4">
              <div>
                <label class="form-label">Nama Organisasi <span class="text-red-500">*</span></label>
                <input type="text" name="org_name" class="form-input" value="<?=e($_POST['org_name']??'')?>">
              </div>
              <div>
                <label class="form-label">Alamat</label>
                <textarea name="address" class="form-textarea" rows="2"><?=e($_POST['address']??'')?></textarea>
              </div>
            </div>
            <div>
              <label class="form-label" for="password">Password <span class="text-red-500">*</span></label>
              <input type="password" name="password" id="password" required minlength="6" class="form-input">
              <p class="form-hint">Minimal 6 karakter</p>
            </div>
          </div>

          <div class="flex gap-3 pt-2">
            <button type="submit" class="btn btn-primary"><i data-lucide="save" class="w-4 h-4"></i> Simpan Pengguna</button>
            <a href="<?=BASE_URL?>/admin/users" class="btn btn-secondary">Batal</a>
          </div>
        </form>
      </div>
    </div></main>
  </div>
</div>
<script>
function toggleRoleFields(role) {
  const orgFields = document.getElementById('org-fields');
  if (role === 'EVENT_ORGANIZER' || role === 'TENANT') {
    orgFields.classList.remove('hidden');
    orgFields.querySelectorAll('input,textarea').forEach(el => el.required = true);
  } else {
    orgFields.classList.add('hidden');
    orgFields.querySelectorAll('input,textarea').forEach(el => el.required = false);
  }
}
document.addEventListener('DOMContentLoaded',()=>toggleRoleFields(document.getElementById('role').value));
</script>
<?php require_once ROOT_PATH.'/components/layout/footer.php'; ?>
