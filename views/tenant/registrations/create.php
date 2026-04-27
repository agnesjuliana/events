<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_tenant('registrations');
flash_banner($flash??null);
?>
<div class="mb-5">
  <a href="<?=BASE_URL?>/tenant/events/<?=$event['id']?>" class="text-sm text-slate-400 hover:text-orange-500 flex items-center gap-1 w-fit">
    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke Detail Event
  </a>
  <h2 class="page-title mt-2"><?=e($pageTitle??'Daftar Event')?></h2>
  <p class="text-sm text-slate-400 mt-0.5">Mendaftar sebagai: <strong><?=e($tenant['organization_name']??'')?></strong></p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

  <!-- Main Form -->
  <div class="lg:col-span-2">
    <form method="POST" action="<?=BASE_URL?>/tenant/registrations/store" enctype="multipart/form-data">
      <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
      <input type="hidden" name="event_id" value="<?=$event['id']?>">

      <!-- Event Summary -->
      <div class="card mb-4 border border-indigo-100 dark:border-indigo-900 bg-indigo-50/50 dark:bg-indigo-950/20">
        <h3 class="font-semibold text-sm mb-2 text-indigo-700 dark:text-indigo-300">Event yang Dipilih</h3>
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-indigo-100 dark:bg-indigo-900/40 flex items-center justify-center flex-shrink-0">
            <i data-lucide="calendar" class="w-5 h-5 text-indigo-600"></i>
          </div>
          <div>
            <p class="font-medium"><?=e($event['name'])?></p>
            <p class="text-xs text-slate-400"><?=formatDate($event['event_start'],'d M Y')?> · <?=e($event['venue_name']??$event['external_venue_name']??'Venue TBD')?></p>
          </div>
        </div>
      </div>

      <!-- Catatan -->
      <div class="card mb-4">
        <h3 class="font-semibold mb-3">Catatan Tambahan</h3>
        <div>
          <label class="form-label">Catatan / Keterangan (opsional)</label>
          <textarea name="notes" rows="3" class="form-textarea" placeholder="Ceritakan produk yang akan Anda tampilkan, kebutuhan khusus venue, dsb."><?=e($_POST['notes']??'')?></textarea>
        </div>
      </div>

      <!-- Dokumen -->
      <div class="card mb-4">
        <h3 class="font-semibold mb-1">Dokumen Pendaftaran</h3>
        <p class="text-xs text-slate-400 mb-4">Lampirkan dokumen yang diperlukan. Anda dapat menggunakan dokumen yang pernah diunggah sebelumnya atau upload baru.</p>

        <!-- Existing documents to reuse -->
        <?php if(!empty($myDocs)): ?>
        <div class="mb-4">
          <p class="text-sm font-medium mb-2">📎 Dokumen Tersimpan</p>
          <div class="space-y-2">
            <?php foreach($myDocs as $doc): ?>
            <label class="flex items-start gap-3 p-3 rounded-xl border border-slate-100 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors cursor-pointer">
              <input type="checkbox" name="existing_docs[]" value="<?=$doc['id']?>" class="mt-0.5 rounded accent-orange-500">
              <div class="flex-1 min-w-0">
                <p class="text-sm font-medium"><?=e($doc['document_name']?:$doc['document_type'])?></p>
                <p class="text-xs text-slate-400"><?=isset(DOC_TYPE_LABELS[$doc['document_type']])?DOC_TYPE_LABELS[$doc['document_type']]:$doc['document_type']?> · <?=formatDate($doc['created_at'])?></p>
              </div>
              <?php $vb=statusBadge($doc['verified_status']); ?><span class="badge badge-<?=$vb['color']?> flex-shrink-0"><?=$vb['label']?></span>
            </label>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>

        <!-- Upload New Docs -->
        <div>
          <p class="text-sm font-medium mb-2">📤 Upload Dokumen Baru</p>
          <div id="doc-upload-container" class="space-y-3">
            <div class="doc-row border border-dashed border-slate-200 dark:border-slate-700 rounded-xl p-4">
              <div class="grid grid-cols-5 gap-3">
                <div class="col-span-2">
                  <label class="form-label text-xs">Jenis Dokumen</label>
                  <select name="doc_types[]" class="form-select text-sm py-1.5">
                    <?php foreach(DOC_TYPE_LABELS as $v=>$l): ?>
                    <option value="<?=$v?>"><?=$l?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-span-3">
                  <label class="form-label text-xs">File</label>
                  <input type="file" name="new_docs[]" class="form-input text-sm file:mr-3 file:py-1 file:px-2 file:border-0 file:rounded-lg file:bg-orange-100 file:text-orange-600 file:text-xs file:cursor-pointer" accept=".pdf,.jpg,.png,.jpeg,.webp">
                </div>
              </div>
            </div>
          </div>
          <button type="button" onclick="addDocRow()" class="btn btn-ghost btn-sm mt-2 text-orange-500">
            <i data-lucide="plus" class="w-4 h-4"></i> Tambah Dokumen
          </button>
        </div>
      </div>

      <!-- Submit -->
      <div class="flex gap-3">
        <button type="submit" class="btn btn-primary">
          <i data-lucide="send" class="w-4 h-4"></i> Kirim Pendaftaran
        </button>
        <a href="<?=BASE_URL?>/tenant/events/<?=$event['id']?>" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>

  <!-- Sidebar -->
  <div class="space-y-4">

    <!-- Reminder -->
    <div class="card bg-orange-50 dark:bg-orange-950/30 border-orange-100 dark:border-orange-900">
      <h3 class="font-semibold text-orange-700 dark:text-orange-300 mb-2 text-sm flex items-center gap-2">
        <i data-lucide="info" class="w-4 h-4"></i> Informasi
      </h3>
      <ul class="space-y-1.5 text-xs text-orange-600 dark:text-orange-400">
        <li>• Pendaftaran Anda akan ditinjau oleh penyelenggara</li>
        <li>• Anda akan mendapat notifikasi setelah disetujui</li>
        <li>• Slot akan ditetapkan oleh penyelenggara setelah persetujuan</li>
        <li>• Dokumen yang sudah diverifikasi dapat digunakan ulang</li>
      </ul>
    </div>

    <!-- Event info -->
    <div class="card">
      <h3 class="font-semibold text-sm mb-3 border-b border-slate-100 dark:border-slate-700 pb-2">Ringkasan Event</h3>
      <div class="space-y-2 text-xs">
        <div class="flex justify-between"><span class="text-slate-400">Event</span><span class="font-medium text-right max-w-36 truncate"><?=e($event['name'])?></span></div>
        <div class="flex justify-between"><span class="text-slate-400">Mulai</span><span class="font-medium"><?=formatDate($event['event_start'],'d M Y')?></span></div>
        <div class="flex justify-between"><span class="text-slate-400">Selesai</span><span class="font-medium"><?=formatDate($event['event_end'],'d M Y')?></span></div>
        <?php if($event['registration_deadline']): ?>
        <div class="flex justify-between"><span class="text-slate-400">Deadline</span><span class="font-medium text-amber-500"><?=formatDate($event['registration_deadline'],'d M Y')?></span></div>
        <?php endif; ?>
        <div class="flex justify-between"><span class="text-slate-400">Organizer</span><span class="font-medium"><?=e($event['organizer_name']??'Disporapar')?></span></div>
      </div>
    </div>
  </div>
</div>

<script>
function addDocRow() {
  const container = document.getElementById('doc-upload-container');
  const row = container.querySelector('.doc-row').cloneNode(true);
  row.querySelector('input[type="file"]').value = '';
  const removeBtn = document.createElement('button');
  removeBtn.type = 'button';
  removeBtn.className = 'btn btn-ghost btn-sm btn-icon text-red-400 absolute top-2 right-2';
  removeBtn.innerHTML = '<i data-lucide="x" class="w-3.5 h-3.5"></i>';
  removeBtn.onclick = () => row.remove();
  row.style.position = 'relative';
  row.appendChild(removeBtn);
  container.appendChild(row);
  if (typeof lucide !== 'undefined') lucide.createIcons();
}
</script>

<?php layout_close(); ?>