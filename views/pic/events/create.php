<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_pic('events');
flash_banner($flash??null);
?>
<div class="mb-5">
  <a href="<?=BASE_URL?>/pic/events" class="text-sm text-slate-400 hover:text-emerald-500 flex items-center gap-1 w-fit"><i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke Event</a>
  <h2 class="page-title mt-2">Buat Event Baru</h2>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  <div class="lg:col-span-2">
    <form method="POST" action="<?=BASE_URL?>/pic/events/store" enctype="multipart/form-data" id="event-form">
      <input type="hidden" name="_csrf" value="<?=csrfToken()?>">

      <!-- Informasi Dasar -->
      <div class="card mb-4">
        <h3 class="font-semibold mb-4 flex items-center gap-2"><i data-lucide="info" class="w-4 h-4 text-slate-400"></i> Informasi Dasar</h3>
        <div class="space-y-4">
          <div>
            <label class="form-label" for="name">Nama Event <span class="text-red-500">*</span></label>
            <input type="text" name="name" id="name" required class="form-input" placeholder="Judul event yang menarik" value="<?=e($_POST['name']??'')?>">
          </div>
          <div>
            <label class="form-label" for="description">Deskripsi</label>
            <textarea name="description" id="description" rows="4" class="form-textarea" placeholder="Jelaskan event, persyaratan tenant, kategori produk yang diperbolehkan, dll."><?=e($_POST['description']??'')?></textarea>
          </div>
          <div>
            <label class="form-label">Banner Event</label>
            <div class="border-2 border-dashed border-slate-200 dark:border-slate-700 rounded-xl p-5 text-center cursor-pointer hover:border-emerald-400 transition-colors" onclick="document.getElementById('banner').click()">
              <i data-lucide="image-plus" class="w-7 h-7 text-slate-300 mx-auto mb-1.5"></i>
              <p class="text-sm text-slate-400">Klik upload banner event</p>
              <p class="text-xs text-slate-300">JPG, PNG, WEBP — 16:9 direkomendasikan</p>
            </div>
            <input type="file" name="banner" id="banner" accept="image/*" class="hidden" onchange="previewBanner(this)">
            <img id="banner-preview" class="mt-2 w-full h-36 object-cover rounded-xl hidden">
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
                <input type="radio" name="venue_type" value="INTERNAL" class="peer sr-only" <?=($_POST['venue_type']??'INTERNAL')==='INTERNAL'?'checked':''?> onchange="toggleVenueType()">
                <div class="p-4 rounded-xl border-2 border-slate-200 dark:border-slate-700 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 dark:peer-checked:bg-emerald-950/30 transition-all">
                  <i data-lucide="building-2" class="w-5 h-5 text-slate-400 peer-checked:text-emerald-600 mb-1"></i>
                  <p class="text-sm font-medium">Venue Disporapar</p>
                  <p class="text-xs text-slate-400">Venue resmi milik Disporapar</p>
                </div>
              </label>
              <label class="relative cursor-pointer">
                <input type="radio" name="venue_type" value="EXTERNAL" class="peer sr-only" <?=($_POST['venue_type']??'')==='EXTERNAL'?'checked':''?> onchange="toggleVenueType()">
                <div class="p-4 rounded-xl border-2 border-slate-200 dark:border-slate-700 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 dark:peer-checked:bg-emerald-950/30 transition-all">
                  <i data-lucide="map" class="w-5 h-5 text-slate-400 mb-1"></i>
                  <p class="text-sm font-medium">Venue Eksternal</p>
                  <p class="text-xs text-slate-400">Venue di luar Disporapar</p>
                </div>
              </label>
            </div>
          </div>

          <!-- Internal Venue -->
          <div id="internal-venue">
            <label class="form-label" for="venue_id">Pilih Venue <span class="text-red-500">*</span></label>
            <select name="venue_id" id="venue_id" class="form-select">
              <option value="">-- Pilih venue --</option>
              <?php foreach($venues as $v): ?>
              <option value="<?=$v['id']?>" <?=($_POST['venue_id']??'')===$v['id']?'selected':''?>>
                <?=e($v['name'])?> (Kap. <?=number_format($v['capacity'])?> orang)
              </option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- External Venue -->
          <div id="external-venue" class="hidden space-y-3">
            <div>
              <label class="form-label">Nama Venue <span class="text-red-500">*</span></label>
              <input type="text" name="external_venue_name" class="form-input" placeholder="Nama venue eksternal" value="<?=e($_POST['external_venue_name']??'')?>">
            </div>
            <div>
              <label class="form-label">Alamat Venue</label>
              <textarea name="external_venue_address" rows="2" class="form-textarea" placeholder="Alamat lengkap venue"><?=e($_POST['external_venue_address']??'')?></textarea>
            </div>
            <div>
              <label class="form-label">Kapasitas (orang)</label>
              <input type="number" name="external_venue_capacity" class="form-input" min="0" value="<?=e($_POST['external_venue_capacity']??0)?>">
            </div>
          </div>
        </div>
      </div>

      <!-- Jadwal & Slot -->
      <div class="card mb-4">
        <h3 class="font-semibold mb-4 flex items-center gap-2"><i data-lucide="calendar" class="w-4 h-4 text-slate-400"></i> Jadwal & Kapasitas</h3>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="form-label" for="event_start">Tanggal & Waktu Mulai <span class="text-red-500">*</span></label>
            <input type="datetime-local" name="event_start" id="event_start" required class="form-input" value="<?=e($_POST['event_start']??'')?>">
          </div>
          <div>
            <label class="form-label" for="event_end">Tanggal & Waktu Selesai <span class="text-red-500">*</span></label>
            <input type="datetime-local" name="event_end" id="event_end" required class="form-input" value="<?=e($_POST['event_end']??'')?>">
          </div>
          <div>
            <label class="form-label" for="registration_deadline">Deadline Pendaftaran</label>
            <input type="datetime-local" name="registration_deadline" id="registration_deadline" class="form-input" value="<?=e($_POST['registration_deadline']??'')?>">
          </div>
          <div>
            <label class="form-label" for="slot_size">Ukuran Slot Default (m²)</label>
            <input type="number" name="slot_size" id="slot_size" class="form-input" min="0" step="0.5" value="<?=e($_POST['slot_size']??0)?>">
          </div>
          <div class="col-span-2">
            <label class="form-label" for="capacity">Kapasitas Peserta (orang)</label>
            <input type="number" name="capacity" id="capacity" class="form-input" min="0" value="<?=e($_POST['capacity']??0)?>">
          </div>
        </div>
      </div>

      <div class="flex gap-3">
        <button type="submit" class="btn btn-primary"><i data-lucide="save" class="w-4 h-4"></i> Simpan sebagai Draft</button>
        <a href="<?=BASE_URL?>/pic/events" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>

  <!-- Sidebar tips -->
  <div class="space-y-4">
    <div class="card bg-emerald-50 dark:bg-emerald-950/30 border-emerald-100 dark:border-emerald-900">
      <h3 class="font-semibold text-emerald-700 dark:text-emerald-300 mb-3 text-sm flex items-center gap-2">
        <i data-lucide="lightbulb" class="w-4 h-4"></i> Alur Pembuatan Event
      </h3>
      <ol class="space-y-2 text-xs text-emerald-600 dark:text-emerald-400">
        <li class="flex gap-2"><span class="font-bold">1.</span> Isi form dan simpan sebagai <strong>Draft</strong></li>
        <li class="flex gap-2"><span class="font-bold">2.</span> Tambahkan slot di halaman detail event</li>
        <li class="flex gap-2"><span class="font-bold">3.</span> Klik <strong>"Ajukan ke Admin"</strong> untuk persetujuan</li>
        <li class="flex gap-2"><span class="font-bold">4.</span> Setelah disetujui, tenant dapat mendaftar</li>
        <li class="flex gap-2"><span class="font-bold">5.</span> Tinjau dan setujui pendaftaran masuk</li>
        <li class="flex gap-2"><span class="font-bold">6.</span> Tetapkan slot untuk peserta yang disetujui</li>
      </ol>
    </div>
    <div class="card bg-amber-50 dark:bg-amber-950/30 border-amber-100 dark:border-amber-900">
      <div class="flex gap-2.5">
        <i data-lucide="info" class="w-4 h-4 text-amber-500 flex-shrink-0 mt-0.5"></i>
        <p class="text-xs text-amber-600 dark:text-amber-400">Event yang diajukan akan ditinjau oleh Admin Disporapar sebelum dipublikasikan kepada tenant.</p>
      </div>
    </div>
  </div>
</div>

<script>
function toggleVenueType() {
  const type = document.querySelector('input[name="venue_type"]:checked')?.value;
  document.getElementById('internal-venue').classList.toggle('hidden', type !== 'INTERNAL');
  document.getElementById('external-venue').classList.toggle('hidden', type !== 'EXTERNAL');
  document.getElementById('venue_id').required = (type === 'INTERNAL');
}
function previewBanner(input) {
  const p = document.getElementById('banner-preview');
  if (input.files?.[0]) {
    const reader = new FileReader();
    reader.onload = e => { p.src = e.target.result; p.classList.remove('hidden'); };
    reader.readAsDataURL(input.files[0]);
  }
}
document.addEventListener('DOMContentLoaded', toggleVenueType);
</script>

<?php layout_close(); ?>