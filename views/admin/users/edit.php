<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_admin('users');
flash_banner($flash??null);
?>
<div class="page-header">
  <div><h2 class="page-title"><?=e($pageTitle??'Pengguna')?></h2></div>
</div>
<div class="card">
  <div class="empty-state py-12">
    <i data-lucide="wrench" class="empty-state-icon"></i>
    <p class="text-sm font-medium">Halaman ini sedang dikembangkan</p>
    <p class="text-xs mt-1">Module: Pengguna</p>
  </div>
</div>
<?php layout_close(); ?>