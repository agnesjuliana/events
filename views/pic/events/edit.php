<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_pic('events');
flash_banner($flash??null);
?>
<div class="mb-5">
  <a href="<?=BASE_URL?>/pic/events/<?=$event['id']?>" class="text-sm text-slate-400 hover:text-emerald-500 flex items-center gap-1 w-fit"><i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke Detail Event</a>
  <h2 class="page-title mt-2">Edit Event</h2>
  <p class="text-sm text-slate-400">Mengedit: <strong><?=e($event['name'])?></strong></p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  <div class="lg:col-span-2">
    <form method="POST" action="<?=BASE_URL?>/pic/events/<?=$event['id']?>/update" enctype="multipart/form-data">
      <input type="hidden" name="_csrf" value="<?=csrfToken()?>">

      <!-- Informasi Dasar -->
      <div class="card mb-4">
        <h3 class="font-semibold mb-4 flex items-center gap-2"><i data-lucide="info" class="w-4 h-4 text-slate-400"></i> Informasi Dasar</h3>
        <div class="space-y-4">
          <div>
            <label class="form-label" for="name">Nama Event <span class="text-red-500">*</span></label>
            <input type="text" name="name" id="name" required class="form-input" value="<?=e($event['name'])?>">
          </div>
          <div>
            <label class="form-label" for="description">Deskripsi</label>
            <textarea name="description" id="description" rows="4" class="form-textarea"><?=e($event['description']??'')?></textarea>
          </div>
          <div>
            <label class="form-label">Banner Event <span class="text-xs text-slate-400">(kosongkan jika tidak ingin mengubah)</span></label>
            <?php if($event['banner_url']): ?>
            <img src="<?=e($event['banner_url'])?>" class="w-full h-32 object-cover rounded-xl mb-2">
            <?php endif; ?>
            <div class="border-2 border-dashed border-slate-200 dark:border-slate-700 rounded-xl p-4 text-center cursor-pointer hover:border-emerald-400 transition-colors" onclick="document.getElementById('banner').click()">
              <i data-lucide="image-plus" class="w-6 h-6 text-slate-300 mx-auto mb-1"></i>
              <p class="text-sm text-slate-400">Klik untuk ganti banner</p>
            </div>
            <input type="file" name="banner" id="banner" accept="image/*" class="hidden" onchange="previewBanner(this)">
            <img id="banner-preview" class="mt-2 w-full h-32 object-cover rounded-xl hidden">
          </div>
        </div>
      </div>

      <!-- Venue -->
      <div class="card mb-4">
        <h3 class="font-semibold mb-4 flex items-center gap-2"><i data-lucide="map-pin" class="w-4 h-4 text-slate-400"></i> Venue</h3>
        <div class="space-y-4">
          <div>
            <label class="form-label">Tipe Venue <span class="text-red-500">*</span></label>
            <div class="grid grid-cols-2 gap-3">
              <label class="relative cursor-pointer">
                <input type="radio" name="venue_type" value="INTERNAL" class="peer sr-only" <?=($event['venue_type']??'INTERNAL')==='INTERNAL'?'checked':''?> onchange="toggleVenueType()">
                <div class="p-4 rounded-xl border-2 border-slate-200 dark:border-slate-700 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 dark:peer-checked:bg-emerald-950/30 transition-all">
                  <p class="text-sm font-medium">Venue Disporapar</p>
                  <p class="text-xs text-slate-400">Venue resmi</p>
                </div>
              </label>
              <label class="relative cursor-pointer">
                <input type="radio" name="venue_type" value="EXTERNAL" class="peer sr-only" <?=($event['venue_type']??'')==='EXTERNAL'?'checked':''?> onchange="toggleVenueType()">
                <div class="p-4 rounded-xl border-2 border-slate-200 dark:border-slate-700 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 dark:peer-checked:bg-emerald-950/30 transition-all">
                  <p class="text-sm font-medium">Venue Eksternal</p>
                  <p class="text-xs text-slate-400">Venue luar</p>
                </div>
              </label>
            </div>
          </div>
          <div id="internal-venue" <?=($event['venue_type']??'INTERNAL')==='EXTERNAL'?'class="hidden"':''?>>
            <label class="form-label">Pilih Venue</label>
            <select name="venue_id" id="venue_id" class="form-select">
              <option value="">-- Pilih venue --</option>
              <?php foreach($venues as $v): ?>
              <option value="<?=$v['id']?>" <?=($event['venue_id']??'')===$v['id']?'selected':''?>><?=e($v['name'])?> (Kap. <?=number_format($v['capacity']??0)?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div id="external-venue" <?=($event['venue_type']??'INTERNAL')!=='EXTERNAL'?'class="hidden"':''?>>
            <div class="space-y-3">
              <div>
                <label class="form-label">Nama Venue Eksternal</label>
                <input type="text" name="external_venue_name" class="form-input" value="<?=e($event['external_venue_name']??'')?>">
              </div>
              <div>
                <label class="form-label">Alamat</label>
                <textarea name="external_venue_address" rows="2" class="form-textarea"><?=e($event['external_venue_address']??'')?></textarea>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Jadwal -->
      <div class="card mb-4">
        <h3 class="font-semibold mb-4 flex items-center gap-2"><i data-lucide="calendar" class="w-4 h-4 text-slate-400"></i> Jadwal & Kapasitas</h3>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="form-label">Tanggal Mulai <span class="text-red-500">*</span></label>
            <input type="datetime-local" name="event_start" required class="form-input" value="<?=date('Y-m-d\TH:i',strtotime($event['event_start']))?>">
          </div>
          <div>
            <label class="form-label">Tanggal Selesai <span class="text-red-500">*</span></label>
            <input type="datetime-local" name="event_end" required class="form-input" value="<?=date('Y-m-d\TH:i',strtotime($event['event_end']))?>">
          </div>
          <div>
            <label class="form-label">Deadline Pendaftaran</label>
            <input type="datetime-local" name="registration_deadline" class="form-input" value="<?=$event['registration_deadline']?date('Y-m-d\TH:i',strtotime($event['registration_deadline'])):''?>">
          </div>
          <div>
            <label class="form-label">Kapasitas Peserta</label>
            <input type="number" name="capacity" class="form-input" min="0" value="<?=e($event['capacity']??0)?>">
          </div>
          <div class="col-span-2">
            <label class="form-label">Ukuran Slot Default (m²)</label>
            <input type="number" name="slot_size" class="form-input" min="0" step="0.5" value="<?=e($event['slot_size']??0)?>">
          </div>
        </div>
      </div>

      <div class="flex gap-3">
        <button type="submit" class="btn btn-primary"><i data-lucide="save" class="w-4 h-4"></i> Simpan Perubahan</button>
        <a href="<?=BASE_URL?>/pic/events/<?=$event['id']?>" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>

  <!-- Tips -->
  <div>
    <div class="card bg-amber-50 dark:bg-amber-950/30 border-amber-100 dark:border-amber-900">
      <h3 class="font-semibold text-amber-700 dark:text-amber-300 mb-2 text-sm flex items-center gap-2">
        <i data-lucide="alert-triangle" class="w-4 h-4"></i> Catatan
      </h3>
      <ul class="space-y-1.5 text-xs text-amber-600 dark:text-amber-400">
        <li>• Hanya event berstatus <strong>Draft</strong> atau <strong>Ditolak</strong> yang dapat diedit</li>
        <li>• Setelah menyimpan, ajukan ulang ke Admin untuk persetujuan</li>
        <li>• Perubahan pada event yang sudah disetujui tidak dapat dilakukan</li>
      </ul>
    </div>
  </div>
</div>

<script>
function toggleVenueType() {
  const type = document.querySelector('input[name="venue_type"]:checked')?.value;
  document.getElementById('internal-venue').classList.toggle('hidden', type !== 'INTERNAL');
  document.getElementById('external-venue').classList.toggle('hidden', type !== 'EXTERNAL');
}
function previewBanner(input) {
  const p = document.getElementById('banner-preview');
  if (input.files?.[0]) {
    const reader = new FileReader();
    reader.onload = e => { p.src = e.target.result; p.classList.remove('hidden'); };
    reader.readAsDataURL(input.files[0]);
  }
}
</script>
<?php layout_close(); ?>