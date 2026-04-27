<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_tenant('documents');
flash_banner($flash??null);
?>
<div class="mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
  <div>
    <h2 class="page-title"><?=e($pageTitle??'Dokumen Saya')?></h2>
    <p class="text-sm text-slate-500 mt-1">Kelola dokumen legalitas usaha Anda.</p>
  </div>
  <button onclick="openModal('modal-upload-doc')" class="btn btn-primary btn-sm">
    <i data-lucide="upload" class="w-4 h-4"></i> Unggah Dokumen
  </button>
</div>

<!-- Documents Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
  <?php if(empty($documents)): ?>
  <div class="col-span-full card py-16 flex flex-col items-center justify-center">
    <div class="w-16 h-16 bg-slate-50 dark:bg-slate-800 rounded-full flex items-center justify-center mb-3">
      <i data-lucide="file-x" class="w-8 h-8 text-slate-300 dark:text-slate-600"></i>
    </div>
    <p class="font-medium text-slate-700 dark:text-slate-300">Belum ada dokumen</p>
    <p class="text-sm text-slate-500 mt-1 mb-4 text-center max-w-sm">Anda belum mengunggah dokumen apapun. Dokumen diperlukan untuk mendaftar ke berbagai event.</p>
    <button onclick="openModal('modal-upload-doc')" class="btn btn-primary btn-sm">Mulai Unggah</button>
  </div>
  <?php else: ?>
    <?php foreach($documents as $doc): ?>
    <div class="card p-4 flex flex-col relative group">
      <div class="flex items-start gap-3">
        <div class="w-12 h-12 bg-indigo-50 dark:bg-indigo-900/30 rounded-lg flex items-center justify-center shrink-0">
          <i data-lucide="file-text" class="w-6 h-6 text-indigo-600 dark:text-indigo-400"></i>
        </div>
        <div class="flex-1 min-w-0">
          <h4 class="font-semibold text-sm truncate" title="<?=e($doc['document_name'])?>"><?=e($doc['document_name'])?></h4>
          <p class="text-xs text-slate-500 mt-0.5"><?=DOC_TYPE_LABELS[$doc['document_type']] ?? $doc['document_type']?></p>
          <div class="flex items-center gap-2 mt-2 text-xs">
            <?php if($doc['is_verified'] === DOC_VERIFIED): ?>
              <span class="badge badge-emerald py-0.5 px-1.5"><i data-lucide="check" class="w-3 h-3 mr-0.5"></i> Terverifikasi</span>
            <?php elseif($doc['is_verified'] === DOC_DOC_REJECTED): ?>
              <span class="badge badge-red py-0.5 px-1.5"><i data-lucide="x" class="w-3 h-3 mr-0.5"></i> Ditolak</span>
            <?php else: ?>
              <span class="badge badge-gray py-0.5 px-1.5"><i data-lucide="clock" class="w-3 h-3 mr-0.5"></i> Menunggu</span>
            <?php endif; ?>
            <span class="text-slate-400">&bull;</span>
            <span class="text-slate-400"><?=number_format($doc['file_size']/1024, 0, ',', '.')?> KB</span>
          </div>
        </div>
      </div>
      
      <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-800 flex justify-between items-center">
        <p class="text-[10px] text-slate-400">Diunggah: <?=formatDate($doc['uploaded_at'])?></p>
        <div class="flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
          <a href="<?=BASE_URL?><?=e($doc['file_url'])?>" target="_blank" class="btn btn-ghost btn-xs btn-icon" title="Lihat/Unduh">
            <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
          </a>
          <form method="POST" action="<?=BASE_URL?>/tenant/documents/<?=$doc['id']?>/delete" class="inline" onsubmit="return confirm('Hapus dokumen ini?')">
            <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
            <button type="submit" class="btn btn-ghost btn-xs btn-icon text-red-500 hover:bg-red-50" title="Hapus">
              <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
            </button>
          </form>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<!-- Upload Modal -->
<div id="modal-upload-doc" class="modal-overlay">
  <div class="modal-box p-6 max-w-md">
    <div class="flex justify-between items-center mb-4">
      <h3 class="font-semibold text-lg">Unggah Dokumen</h3>
      <button onclick="closeModal('modal-upload-doc')" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
    </div>
    <form method="POST" action="<?=BASE_URL?>/tenant/documents/upload" enctype="multipart/form-data" class="space-y-4">
      <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
      
      <div>
        <label class="form-label">Tipe Dokumen <span class="text-red-500">*</span></label>
        <select name="document_type" class="form-input" required>
          <option value="">-- Pilih Tipe --</option>
          <?php foreach(DOC_TYPE_LABELS as $val => $label): ?>
            <option value="<?=e($val)?>"><?=e($label)?></option>
          <?php endforeach; ?>
        </select>
      </div>
      
      <div>
        <label class="form-label">Nama File Dokumen (Opsional)</label>
        <input type="text" name="document_name" class="form-input" placeholder="Contoh: KTP Direktur Utama">
        <p class="form-hint">Jika kosong, akan menggunakan nama asli file.</p>
      </div>

      <div>
        <label class="form-label">Pilih File <span class="text-red-500">*</span></label>
        <input type="file" name="file" class="form-input p-2" accept=".pdf,.jpg,.jpeg,.png" required>
        <p class="form-hint">Format yang diizinkan: PDF, JPG, PNG. Maksimal 5MB.</p>
      </div>

      <div class="pt-2 flex justify-end gap-2">
        <button type="button" onclick="closeModal('modal-upload-doc')" class="btn btn-secondary">Batal</button>
        <button type="submit" class="btn btn-primary"><i data-lucide="upload" class="w-4 h-4"></i> Unggah</button>
      </div>
    </form>
  </div>
</div>

<?php layout_close(); ?>