<?php
/**
 * Reusable layout macros for views
 * Include this file at the top of any view, then call layout_open() and layout_close()
 */

function layout_open_admin(string $page = ''): void {
    global $pageTitle, $currentPage;
    $currentPage = $page ?: ($currentPage ?? '');
    require_once ROOT_PATH . '/components/layout/head.php';
    require_once ROOT_PATH . '/components/layout/sidebar_admin.php';
    require_once ROOT_PATH . '/components/layout/header.php';
    echo '<div class="flex h-screen overflow-hidden">';
    echo '<div id="main-content" class="flex-1 flex flex-col ml-0 lg:ml-64 transition-all duration-300 overflow-hidden">';
    echo '<main class="flex-1 overflow-y-auto pt-16"><div class="p-6 fade-in">';
}

function layout_open_pic(string $page = ''): void {
    global $pageTitle, $currentPage;
    $currentPage = $page ?: ($currentPage ?? '');
    require_once ROOT_PATH . '/components/layout/head.php';
    require_once ROOT_PATH . '/components/layout/sidebar_pic.php';
    require_once ROOT_PATH . '/components/layout/header.php';
    echo '<div class="flex h-screen overflow-hidden">';
    echo '<div id="main-content" class="flex-1 flex flex-col ml-0 lg:ml-64 transition-all duration-300 overflow-hidden">';
    echo '<main class="flex-1 overflow-y-auto pt-16"><div class="p-6 fade-in">';
}

function layout_open_tenant(string $page = ''): void {
    global $pageTitle, $currentPage;
    $currentPage = $page ?: ($currentPage ?? '');
    require_once ROOT_PATH . '/components/layout/head.php';
    require_once ROOT_PATH . '/components/layout/sidebar_tenant.php';
    require_once ROOT_PATH . '/components/layout/header.php';
    echo '<div class="flex h-screen overflow-hidden">';
    echo '<div id="main-content" class="flex-1 flex flex-col ml-0 lg:ml-64 transition-all duration-300 overflow-hidden">';
    echo '<main class="flex-1 overflow-y-auto pt-16"><div class="p-6 fade-in">';
}

function layout_close(): void {
    echo '</div></main></div></div>';
    require_once ROOT_PATH . '/components/layout/footer.php';
}

function flash_banner(?array $flash): void {
    if (!$flash) return;
    $type = $flash['type'];
    $isError = $type === 'error';
    echo '<div class="flex items-center gap-3 p-3.5 rounded-xl mb-5 '
        . ($isError ? 'bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300' : 'bg-green-50 dark:bg-green-950/40 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-300')
        . '" data-auto-dismiss="4500">'
        . '<i data-lucide="' . ($isError ? 'x-circle' : 'check-circle') . '" class="w-4 h-4 flex-shrink-0"></i>'
        . '<span class="text-sm">' . $flash['message'] . '</span></div>';
}

function reject_modal(string $modalId, string $formAction, string $label = 'Alasan Penolakan'): void { ?>
<div id="<?=$modalId?>" class="modal-overlay">
  <div class="modal-box p-6">
    <h3 class="font-semibold text-lg mb-1">Tolak</h3>
    <p class="text-sm text-slate-500 dark:text-slate-400 mb-4">Masukkan alasan penolakan. Alasan ini akan dikirimkan ke pihak terkait.</p>
    <form method="POST" action="<?=$formAction?>">
      <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
      <div class="mb-4">
        <label class="form-label"><?=$label?> <span class="text-red-500">*</span></label>
        <textarea name="reason" required rows="3" class="form-textarea" placeholder="Jelaskan alasan penolakan..."></textarea>
      </div>
      <div class="flex gap-2 justify-end">
        <button type="button" onclick="closeModal('<?=$modalId?>')" class="btn btn-secondary btn-sm">Batal</button>
        <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
      </div>
    </form>
  </div>
</div>
<?php }

function status_badge_html(string $status): string {
    $b = statusBadge($status);
    return '<span class="badge badge-' . $b['color'] . '">' . $b['label'] . '</span>';
}
