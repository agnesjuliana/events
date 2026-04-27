<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_pic('venue-bookings');
flash_banner($flash??null);
?>
<div class="mb-5">
  <a href="<?=BASE_URL?>/pic/venue-bookings" class="text-sm text-slate-400 hover:text-emerald-500 flex items-center gap-1 w-fit"><i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali</a>
  <h2 class="page-title mt-2">Ajukan Pemesanan Venue</h2>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 max-w-5xl">
  <div class="lg:col-span-2">
    <div class="card">
      <form method="POST" action="<?=BASE_URL?>/pic/venue-bookings/store" class="space-y-5">
        <input type="hidden" name="_csrf" value="<?=csrfToken()?>">

        <div>
          <label class="form-label" for="venue_id">Venue <span class="text-red-500">*</span></label>
          <select name="venue_id" id="venue_id" required class="form-select" onchange="updateVenueInfo(this)">
            <option value="">-- Pilih venue --</option>
            <?php foreach($venues as $v): ?>
            <option value="<?=$v['id']?>"
              data-capacity="<?=$v['capacity']?>"
              data-address="<?=e($v['address']??'')?>"
              data-price-low="<?=$v['lowest_price']??0?>"
              data-price-high="<?=$v['highest_price']??0?>"
              <?=($_POST['venue_id']??'')===$v['id']?'selected':''?>>
              <?=e($v['name'])?></option>
            <?php endforeach; ?>
          </select>
          <!-- Venue Info Preview -->
          <div id="venue-info" class="mt-3 p-3 bg-slate-50 dark:bg-slate-700 rounded-xl hidden">
            <div class="grid grid-cols-2 gap-2 text-xs">
              <div><p class="text-slate-400">Kapasitas</p><p class="font-medium" id="vi-capacity">-</p></div>
              <div><p class="text-slate-400">Harga</p><p class="font-medium" id="vi-price">-</p></div>
              <div class="col-span-2"><p class="text-slate-400">Alamat</p><p class="font-medium" id="vi-address">-</p></div>
            </div>
          </div>
        </div>

        <div>
          <label class="form-label" for="event_id">Event (opsional)</label>
          <select name="event_id" id="event_id" class="form-select">
            <option value="">-- Tidak terkait event --</option>
            <?php foreach($myEvents as $ev): ?>
            <option value="<?=$ev['id']?>" <?=($_POST['event_id']??'')===$ev['id']?'selected':''?>><?=e($ev['name'])?></option>
            <?php endforeach; ?>
          </select>
          <p class="form-hint">Hubungkan pemesanan ini ke salah satu event Anda</p>
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="form-label" for="booking_start">Tanggal Mulai <span class="text-red-500">*</span></label>
            <input type="datetime-local" name="booking_start" id="booking_start" required class="form-input" value="<?=e($_POST['booking_start']??'')?>">
          </div>
          <div>
            <label class="form-label" for="booking_end">Tanggal Selesai <span class="text-red-500">*</span></label>
            <input type="datetime-local" name="booking_end" id="booking_end" required class="form-input" value="<?=e($_POST['booking_end']??'')?>">
          </div>
        </div>

        <div>
          <label class="form-label" for="notes">Catatan / Kebutuhan Khusus</label>
          <textarea name="notes" id="notes" rows="3" class="form-textarea" placeholder="Jelaskan kebutuhan khusus Anda, setup layout, dsb."><?=e($_POST['notes']??'')?></textarea>
        </div>

        <div class="flex gap-3 pt-2">
          <button type="submit" class="btn btn-primary"><i data-lucide="send" class="w-4 h-4"></i> Ajukan Pemesanan</button>
          <a href="<?=BASE_URL?>/pic/venue-bookings" class="btn btn-secondary">Batal</a>
        </div>
      </form>
    </div>
  </div>

  <div class="space-y-4">
    <div class="card bg-emerald-50 dark:bg-emerald-950/30 border-emerald-100 dark:border-emerald-900">
      <h3 class="font-semibold text-emerald-700 dark:text-emerald-300 mb-2 text-sm"><i data-lucide="info" class="w-4 h-4 inline mr-1"></i>Alur Pemesanan</h3>
      <ol class="space-y-1.5 text-xs text-emerald-600 dark:text-emerald-400">
        <li>1. Isi dan ajukan form ini</li>
        <li>2. Admin akan meninjau pemesanan</li>
        <li>3. Anda mendapat notifikasi persetujuan</li>
        <li>4. Harga final ditentukan oleh Admin</li>
      </ol>
    </div>
    <!-- Venue List Preview -->
    <?php if(!empty($venues)): ?>
    <div class="card">
      <h3 class="font-semibold text-sm mb-3">Venue Tersedia</h3>
      <div class="space-y-2">
        <?php foreach(array_slice($venues,0,5) as $v): ?>
        <div class="flex items-center gap-2.5 p-2 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors cursor-pointer" onclick="document.getElementById('venue_id').value='<?=$v['id']?>'; updateVenueInfo(document.getElementById('venue_id'))">
          <div class="w-7 h-7 rounded-lg bg-slate-100 dark:bg-slate-700 flex items-center justify-center flex-shrink-0">
            <i data-lucide="building-2" class="w-3.5 h-3.5 text-slate-400"></i>
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-sm font-medium truncate"><?=e($v['name'])?></p>
            <p class="text-xs text-slate-400"><?=number_format($v['capacity'])?> orang</p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>

<script>
function formatRp(n) {
  return 'Rp ' + parseInt(n).toLocaleString('id-ID');
}
function updateVenueInfo(sel) {
  const opt = sel.options[sel.selectedIndex];
  const info = document.getElementById('venue-info');
  if (!opt.value) { info.classList.add('hidden'); return; }
  info.classList.remove('hidden');
  document.getElementById('vi-capacity').textContent = Number(opt.dataset.capacity).toLocaleString('id-ID') + ' orang';
  const lo = parseFloat(opt.dataset.priceLow), hi = parseFloat(opt.dataset.priceHigh);
  document.getElementById('vi-price').textContent = lo > 0 ? formatRp(lo) + (hi > lo ? ' — ' + formatRp(hi) : '') : 'Gratis';
  document.getElementById('vi-address').textContent = opt.dataset.address || '-';
}
</script>

<?php layout_close(); ?>