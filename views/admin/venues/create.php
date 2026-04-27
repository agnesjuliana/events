<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_admin('venues');
flash_banner($flash??null);
?>
<div class="mb-5">
  <a href="<?=BASE_URL?>/admin/venues" class="text-sm text-slate-400 hover:text-indigo-500 flex items-center gap-1 w-fit"><i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke Venue</a>
  <h2 class="page-title mt-2">Tambah Venue</h2>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 max-w-5xl">
  <div class="lg:col-span-2">
    <div class="card">
      <form method="POST" action="<?=BASE_URL?>/admin/venues/store" class="space-y-5" enctype="multipart/form-data">
        <input type="hidden" name="_csrf" value="<?=csrfToken()?>">

        <div>
          <label class="form-label" for="name">Nama Venue <span class="text-red-500">*</span></label>
          <input type="text" name="name" id="name" required class="form-input" placeholder="Nama venue" value="<?=e($_POST['name']??'')?>">
        </div>

        <div>
          <label class="form-label" for="address">Alamat <span class="text-red-500">*</span></label>
          <textarea name="address" id="address" required rows="2" class="form-textarea" placeholder="Alamat lengkap venue"><?=e($_POST['address']??'')?></textarea>
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="form-label" for="capacity">Kapasitas (orang)</label>
            <input type="number" name="capacity" id="capacity" class="form-input" min="0" value="<?=e($_POST['capacity']??0)?>">
          </div>
          <div>
            <label class="form-label" for="status">Status</label>
            <select name="status" id="status" class="form-select">
              <option value="ACTIVE">Aktif</option>
              <option value="INACTIVE">Nonaktif</option>
              <option value="MAINTENANCE">Maintenance</option>
            </select>
          </div>
          <div>
            <label class="form-label" for="lowest_price">Harga Terendah (Rp)</label>
            <input type="number" name="lowest_price" id="lowest_price" class="form-input" min="0" value="<?=e($_POST['lowest_price']??0)?>">
          </div>
          <div>
            <label class="form-label" for="highest_price">Harga Tertinggi (Rp)</label>
            <input type="number" name="highest_price" id="highest_price" class="form-input" min="0" value="<?=e($_POST['highest_price']??0)?>">
          </div>
          <div>
            <label class="form-label" for="available_from">Tersedia Dari</label>
            <input type="date" name="available_from" id="available_from" class="form-input" value="<?=e($_POST['available_from']??'')?>">
          </div>
          <div>
            <label class="form-label" for="available_to">Tersedia Sampai</label>
            <input type="date" name="available_to" id="available_to" class="form-input" value="<?=e($_POST['available_to']??'')?>">
          </div>
        </div>

        <div>
          <label class="form-label" for="description">Deskripsi</label>
          <textarea name="description" id="description" rows="3" class="form-textarea" placeholder="Deskripsi venue, fasilitas, dsb."><?=e($_POST['description']??'')?></textarea>
        </div>

        <div>
          <label class="form-label" for="facilities">Fasilitas</label>
          <input type="text" name="facilities" id="facilities" class="form-input" placeholder="cth: Parkir, AC, Toilet, Musholla" value="<?=e($_POST['facilities']??'')?>">
          <p class="form-hint">Pisahkan dengan koma</p>
        </div>

        <div>
          <label class="form-label">Foto Venue</label>
          <div class="border-2 border-dashed border-slate-200 dark:border-slate-700 rounded-xl p-6 text-center cursor-pointer hover:border-indigo-400 transition-colors" onclick="document.getElementById('image').click()">
            <i data-lucide="image-plus" class="w-8 h-8 text-slate-300 mx-auto mb-2"></i>
            <p class="text-sm text-slate-400">Klik untuk upload foto venue</p>
            <p class="text-xs text-slate-300 mt-1">JPG, PNG, WEBP — maks 5MB</p>
          </div>
          <input type="file" name="image" id="image" accept="image/*" class="hidden" onchange="previewImage(this)">
          <img id="img-preview" class="mt-3 w-full h-36 object-cover rounded-xl hidden">
        </div>

        <div class="flex gap-3 pt-2">
          <button type="submit" class="btn btn-primary"><i data-lucide="save" class="w-4 h-4"></i> Simpan Venue</button>
          <a href="<?=BASE_URL?>/admin/venues" class="btn btn-secondary">Batal</a>
        </div>
      </form>
    </div>
  </div>

  <!-- Tips -->
  <div>
    <div class="card bg-indigo-50 dark:bg-indigo-950/30 border-indigo-100 dark:border-indigo-900">
      <h3 class="font-semibold text-indigo-700 dark:text-indigo-300 mb-3 text-sm flex items-center gap-2">
        <i data-lucide="lightbulb" class="w-4 h-4"></i> Tips Pengisian
      </h3>
      <ul class="space-y-2 text-xs text-indigo-600 dark:text-indigo-400">
        <li>• Gunakan nama venue yang jelas dan mudah dikenali</li>
        <li>• Isi kapasitas yang akurat agar organizer dapat merencanakan event dengan baik</li>
        <li>• Upload foto yang representatif untuk membantu organizer memilih venue</li>
        <li>• Isi range harga untuk referensi organizer saat booking</li>
        <li>• Tanggal ketersediaan opsional — kosongkan jika venue selalu tersedia</li>
      </ul>
    </div>
  </div>
</div>

<script>
function previewImage(input) {
  const preview = document.getElementById('img-preview');
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = e => { preview.src = e.target.result; preview.classList.remove('hidden'); };
    reader.readAsDataURL(input.files[0]);
  }
}
</script>
<?php layout_close(); ?>