<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_pic('event-slots');
flash_banner($flash??null);
$sc=['total'=>count($slots??[]),'booked'=>count(array_filter($slots??[],fn($s)=>$s['is_booked']))];
$available=$sc['total']-$sc['booked'];
?>
<div class="mb-5 flex items-center justify-between">
  <div>
    <a href="<?=BASE_URL?>/pic/events/<?=$event['id']?>" class="text-sm text-slate-400 hover:text-emerald-500 flex items-center gap-1 w-fit"><i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke Event</a>
    <h2 class="page-title mt-1"><?=e($pageTitle??'Slot Event')?></h2>
  </div>
  <button onclick="openModal('modal-add-slot')" class="btn btn-primary btn-sm"><i data-lucide="plus" class="w-4 h-4"></i> Tambah Slot</button>
</div>

<!-- Stats Bar -->
<div class="grid grid-cols-3 gap-4 mb-5">
  <?php foreach([['label'=>'Total Slot','val'=>$sc['total'],'color'=>'indigo','icon'=>'grid'],['label'=>'Terisi','val'=>$sc['booked'],'color'=>'emerald','icon'=>'check-square'],['label'=>'Tersedia','val'=>$available,'color'=>'blue','icon'=>'square']] as $s): ?>
  <div class="stat-card">
    <div class="stat-icon bg-<?=$s['color']?>-100 dark:bg-<?=$s['color']?>-900/30">
      <i data-lucide="<?=$s['icon']?>" class="w-5 h-5 text-<?=$s['color']?>-600 dark:text-<?=$s['color']?>-400"></i>
    </div>
    <div>
      <p class="text-xs text-slate-500 font-medium"><?=$s['label']?></p>
      <p class="text-2xl font-bold"><?=$s['val']?></p>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Slot Grid Visual -->
<?php if(!empty($slots)): ?>
<div class="card mb-5">
  <div class="flex items-center justify-between mb-3">
    <h3 class="font-semibold text-sm">Peta Slot</h3>
    <div class="flex gap-3 text-xs text-slate-400">
      <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-emerald-100 dark:bg-emerald-900/40 inline-block"></span>Terisi</span>
      <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-slate-100 dark:bg-slate-700 inline-block"></span>Tersedia</span>
    </div>
  </div>
  <div class="grid grid-cols-8 sm:grid-cols-10 lg:grid-cols-12 gap-1.5">
    <?php foreach($slots as $sl): ?>
    <div title="Slot #<?=$sl['slot_number']?> — <?=$sl['slot_label']??''?> <?=$sl['is_booked']?'(Terisi)':'(Tersedia)'?>"
         class="aspect-square rounded-lg flex items-center justify-center text-xs font-bold transition-all
         <?=$sl['is_booked']?'bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 cursor-not-allowed':'bg-slate-100 dark:bg-slate-700 text-slate-500 hover:bg-indigo-100 dark:hover:bg-indigo-900/40 hover:text-indigo-600 cursor-pointer'?>">
      <?=$sl['slot_number']?>
    </div>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<!-- Slot Table -->
<div class="card p-0 overflow-hidden">
  <?php if(empty($slots)): ?>
  <div class="empty-state py-16">
    <i data-lucide="grid" class="empty-state-icon"></i>
    <p class="font-medium">Belum ada slot dibuat</p>
    <p class="text-xs text-slate-400 mt-1">Buat slot satu per satu atau sekaligus (bulk)</p>
    <button onclick="openModal('modal-add-slot')" class="btn btn-primary btn-sm mt-4"><i data-lucide="plus" class="w-4 h-4"></i> Tambah Slot</button>
  </div>
  <?php else: ?>
  <div class="overflow-x-auto">
    <table class="data-table">
      <thead><tr><th>#</th><th>No. Slot</th><th>Label</th><th>Ukuran</th><th>Harga</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
      <?php foreach($slots as $i=>$sl): ?>
      <tr>
        <td class="text-slate-400 text-xs"><?=$i+1?></td>
        <td><span class="inline-flex items-center justify-center w-8 h-8 rounded-lg <?=$sl['is_booked']?'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700':'bg-slate-100 dark:bg-slate-700 text-slate-500'?> font-bold text-sm"><?=$sl['slot_number']?></span></td>
        <td class="text-sm"><?=e($sl['slot_label']??'-')?></td>
        <td class="text-xs text-slate-500"><?=$sl['slot_width']&&$sl['slot_long']?$sl['slot_width'].'×'.$sl['slot_long'].' m':'-'?></td>
        <td class="text-sm font-medium"><?=$sl['price']>0?formatRupiah($sl['price']):'Gratis'?></td>
        <td>
          <?php if($sl['is_booked']): ?>
          <span class="badge badge-emerald">Terisi</span>
          <?php else: ?>
          <span class="badge badge-gray">Tersedia</span>
          <?php endif; ?>
        </td>
        <td>
          <div class="flex gap-1">
            <?php if(!$sl['is_booked']): ?>
            <button onclick="openModal('edit-slot-<?=$sl['id']?>')" class="btn btn-ghost btn-sm btn-icon"><i data-lucide="pencil" class="w-3.5 h-3.5"></i></button>
            <!-- Edit Modal -->
            <div id="edit-slot-<?=$sl['id']?>" class="modal-overlay">
              <div class="modal-box p-6">
                <h3 class="font-semibold mb-3">Edit Slot #<?=$sl['slot_number']?></h3>
                <form method="POST" action="<?=BASE_URL?>/pic/event-slots/<?=$sl['id']?>/update" class="space-y-3">
                  <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
                  <div><label class="form-label text-xs">Label Slot</label>
                    <input type="text" name="slot_label" class="form-input text-sm py-1.5" value="<?=e($sl['slot_label']??'')?>"></div>
                  <div class="grid grid-cols-2 gap-2">
                    <div><label class="form-label text-xs">Lebar (m)</label>
                      <input type="number" name="slot_width" step="0.5" class="form-input text-sm py-1.5" value="<?=e($sl['slot_width']??'')?>"></div>
                    <div><label class="form-label text-xs">Panjang (m)</label>
                      <input type="number" name="slot_long" step="0.5" class="form-input text-sm py-1.5" value="<?=e($sl['slot_long']??'')?>"></div>
                  </div>
                  <div><label class="form-label text-xs">Harga (Rp)</label>
                    <input type="number" name="price" min="0" class="form-input text-sm py-1.5" value="<?=e($sl['price']??0)?>"></div>
                  <div class="flex gap-2 justify-end pt-1">
                    <button type="button" onclick="closeModal('edit-slot-<?=$sl['id']?>')" class="btn btn-secondary btn-sm">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i data-lucide="save" class="w-4 h-4"></i> Simpan</button>
                  </div>
                </form>
              </div>
            </div>
            <form method="POST" action="<?=BASE_URL?>/pic/event-slots/<?=$sl['id']?>/delete" class="inline">
              <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
              <button type="submit" class="btn btn-ghost btn-sm btn-icon text-red-400" data-confirm="Hapus slot #<?=$sl['slot_number']?>?"><i data-lucide="trash-2" class="w-3.5 h-3.5"></i></button>
            </form>
            <?php else: ?>
            <span class="text-xs text-slate-400">Tidak dapat diubah</span>
            <?php endif; ?>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<!-- Add Slot Modal -->
<div id="modal-add-slot" class="modal-overlay">
  <div class="modal-box p-6 max-w-2xl">
    <h3 class="font-semibold text-lg mb-4">Tambah Slot</h3>

    <!-- Tab toggle -->
    <div class="flex gap-1 bg-slate-100 dark:bg-slate-700 rounded-xl p-1 mb-5" id="slot-tab-bar">
      <button onclick="switchTab('multi')" id="tab-multi" class="flex-1 text-sm py-1.5 rounded-lg font-medium transition-all bg-white dark:bg-slate-800 shadow text-slate-700 dark:text-slate-200">
        Multi-Type Bulk
      </button>
      <button onclick="switchTab('single')" id="tab-single" class="flex-1 text-sm py-1.5 rounded-lg font-medium transition-all text-slate-400">
        Satu per Satu
      </button>
    </div>

    <!-- Multi-Type Form -->
    <div id="form-multi">
      <form method="POST" action="<?=BASE_URL?>/pic/event-slots/<?=$event['id']?>/store" class="space-y-4">
        <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
        
        <div id="slot-types-container" class="space-y-3">
          <!-- Default Row -->
          <div class="grid grid-cols-12 gap-2 items-end bg-slate-50 dark:bg-slate-800 p-3 rounded-lg border border-slate-100 dark:border-slate-700">
            <div class="col-span-3">
              <label class="form-label text-[10px] mb-1">Prefix Label</label>
              <input type="text" name="types[0][prefix]" class="form-input text-xs py-1.5" placeholder="cth: VIP" required>
            </div>
            <div class="col-span-2">
              <label class="form-label text-[10px] mb-1">Jumlah</label>
              <input type="number" name="types[0][qty]" min="1" class="form-input text-xs py-1.5" placeholder="Qty" required>
            </div>
            <div class="col-span-2">
              <label class="form-label text-[10px] mb-1">Lebar (m)</label>
              <input type="number" step="0.1" name="types[0][width]" class="form-input text-xs py-1.5" placeholder="Lbr">
            </div>
            <div class="col-span-2">
              <label class="form-label text-[10px] mb-1">Pnjng (m)</label>
              <input type="number" step="0.1" name="types[0][long]" class="form-input text-xs py-1.5" placeholder="Pjg">
            </div>
            <div class="col-span-3">
              <label class="form-label text-[10px] mb-1">Harga (Rp)</label>
              <div class="flex items-center gap-1">
                <input type="number" name="types[0][price]" class="form-input text-xs py-1.5 w-full" placeholder="0">
                <button type="button" class="btn btn-ghost btn-icon text-red-400 opacity-50 cursor-not-allowed" disabled><i data-lucide="trash" class="w-3.5 h-3.5"></i></button>
              </div>
            </div>
          </div>
        </div>

        <button type="button" onclick="addSlotTypeRow()" class="text-xs text-indigo-500 font-medium flex items-center gap-1 hover:text-indigo-600 mt-2">
          <i data-lucide="plus-circle" class="w-3.5 h-3.5"></i> Tambah Tipe Slot Lain
        </button>

        <div class="flex gap-2 justify-end pt-3 border-t border-slate-100 dark:border-slate-700 mt-4">
          <button type="button" onclick="closeModal('modal-add-slot')" class="btn btn-secondary btn-sm">Batal</button>
          <button type="submit" class="btn btn-primary btn-sm"><i data-lucide="save" class="w-4 h-4"></i> Simpan Slot</button>
        </div>
      </form>
    </div>

    <!-- Single Form -->
    <div id="form-single" class="hidden">
      <form method="POST" action="<?=BASE_URL?>/pic/event-slots/<?=$event['id']?>/store" class="space-y-3">
        <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="form-label text-xs">No. Slot <span class="text-red-500">*</span></label>
            <input type="number" name="slot_number" required min="1" class="form-input text-sm" value="<?=$sc['total']+1?>">
          </div>
          <div>
            <label class="form-label text-xs">Label</label>
            <input type="text" name="slot_label" class="form-input text-sm" placeholder="cth. A-01">
          </div>
          <div>
            <label class="form-label text-xs">Lebar (m)</label>
            <input type="number" name="slot_width" step="0.5" class="form-input text-sm" placeholder="3">
          </div>
          <div>
            <label class="form-label text-xs">Panjang (m)</label>
            <input type="number" name="slot_long" step="0.5" class="form-input text-sm" placeholder="3">
          </div>
          <div class="col-span-2">
            <label class="form-label text-xs">Harga (Rp)</label>
            <input type="number" name="price" min="0" class="form-input text-sm" placeholder="0">
          </div>
        </div>
        <div class="flex gap-2 justify-end pt-2">
          <button type="button" onclick="closeModal('modal-add-slot')" class="btn btn-secondary btn-sm">Batal</button>
          <button type="submit" class="btn btn-primary btn-sm"><i data-lucide="plus" class="w-4 h-4"></i> Tambah Slot</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function switchTab(tab) {
  const isMulti = tab === 'multi';
  document.getElementById('form-multi').classList.toggle('hidden', !isMulti);
  document.getElementById('form-single').classList.toggle('hidden', isMulti);
  document.getElementById('tab-multi').className = `flex-1 text-sm py-1.5 rounded-lg font-medium transition-all ${isMulti ? 'bg-white dark:bg-slate-800 shadow text-slate-700 dark:text-slate-200' : 'text-slate-400'}`;
  document.getElementById('tab-single').className = `flex-1 text-sm py-1.5 rounded-lg font-medium transition-all ${!isMulti ? 'bg-white dark:bg-slate-800 shadow text-slate-700 dark:text-slate-200' : 'text-slate-400'}`;
}

let typeIndex = 1;
function addSlotTypeRow() {
  const container = document.getElementById('slot-types-container');
  const row = document.createElement('div');
  row.className = 'grid grid-cols-12 gap-2 items-center bg-slate-50 dark:bg-slate-800 p-3 rounded-lg border border-slate-100 dark:border-slate-700 mt-2';
  row.innerHTML = `
    <div class="col-span-3">
      <input type="text" name="types[${typeIndex}][prefix]" class="form-input text-xs py-1.5" placeholder="Prefix" required>
    </div>
    <div class="col-span-2">
      <input type="number" name="types[${typeIndex}][qty]" min="1" class="form-input text-xs py-1.5" placeholder="Qty" required>
    </div>
    <div class="col-span-2">
      <input type="number" step="0.1" name="types[${typeIndex}][width]" class="form-input text-xs py-1.5" placeholder="Lbr">
    </div>
    <div class="col-span-2">
      <input type="number" step="0.1" name="types[${typeIndex}][long]" class="form-input text-xs py-1.5" placeholder="Pjg">
    </div>
    <div class="col-span-3">
      <div class="flex items-center gap-1">
        <input type="number" name="types[${typeIndex}][price]" class="form-input text-xs py-1.5 w-full" placeholder="Harga">
        <button type="button" onclick="this.closest('.grid').remove()" class="btn btn-ghost btn-icon text-red-500 hover:bg-red-50"><i data-lucide="trash" class="w-3.5 h-3.5"></i></button>
      </div>
    </div>
  `;
  container.appendChild(row);
  if(typeof lucide !== 'undefined') lucide.createIcons();
  typeIndex++;
}
</script>

<?php layout_close(); ?>