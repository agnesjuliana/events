<?php
/**
 * Top Header — shared across all roles
 * Expects $user array in scope
 */
$user ??= Auth::user();
$unreadCount = 0;
if ($user) {
    $unreadCount = (int) Database::fetch(
        "SELECT COUNT(*) as cnt FROM notifications WHERE user_id = ? AND is_read = 0",
        [$user['id']]
    )['cnt'] ?? 0;
}
$rolePrefix = match($user['role'] ?? '') {
    ROLE_ADMIN => 'admin',
    ROLE_PIC   => 'pic',
    default    => 'tenant',
};
?>
<header class="fixed top-0 right-0 left-0 lg:left-64 z-30 bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 h-16 flex items-center px-4 gap-3 transition-all duration-200" id="main-header">
  <!-- Mobile sidebar toggle -->
  <button onclick="document.getElementById('sidebar').classList.toggle('collapsed')"
          class="lg:hidden btn btn-ghost btn-icon mr-1">
    <i data-lucide="menu" class="w-5 h-5"></i>
  </button>

  <!-- Desktop sidebar toggle -->
  <button id="sidebar-toggle" class="hidden lg:flex btn btn-ghost btn-icon">
    <i data-lucide="panel-left" class="w-5 h-5"></i>
  </button>

  <!-- Breadcrumb / page title area -->
  <div class="flex-1 min-w-0">
    <h1 class="text-sm font-semibold text-slate-700 dark:text-slate-200 truncate" id="page-breadcrumb">
      <?= e($pageTitle ?? 'Dashboard') ?>
    </h1>
  </div>

  <div class="flex items-center gap-2">
    <!-- Dark mode toggle -->
    <button onclick="toggleTheme()" class="btn btn-ghost btn-icon" title="Toggle tema">
      <i data-lucide="moon" class="theme-icon-moon w-4 h-4"></i>
      <i data-lucide="sun"  class="theme-icon-sun  w-4 h-4 hidden"></i>
    </button>

    <!-- Notifications -->
    <a href="<?= BASE_URL ?>/<?= $rolePrefix ?>/notifications"
       class="btn btn-ghost btn-icon relative" title="Notifikasi">
      <i data-lucide="bell" class="w-4 h-4"></i>
      <?php if ($unreadCount > 0): ?>
        <span id="notif-count"
              class="absolute -top-0.5 -right-0.5 bg-red-500 text-white text-[10px] font-bold rounded-full w-4 h-4 flex items-center justify-center">
          <?= $unreadCount > 9 ? '9+' : $unreadCount ?>
        </span>
      <?php endif; ?>
    </a>

    <!-- User menu -->
    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
      <button @click="open = !open"
              onclick="this.parentElement.querySelector('[data-dropdown]').classList.toggle('hidden')"
              class="flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
        <div class="w-8 h-8 rounded-full bg-indigo-500 flex items-center justify-center text-white font-semibold text-sm flex-shrink-0">
          <?= strtoupper(substr($user['name'] ?? 'U', 0, 1)) ?>
        </div>
        <div class="hidden sm:block text-left">
          <div class="text-sm font-semibold text-slate-700 dark:text-slate-200 leading-tight max-w-[140px] truncate">
            <?= e($user['name'] ?? '') ?>
          </div>
          <div class="text-xs text-slate-400"><?= e(ROLE_LABELS[$user['role']] ?? '') ?></div>
        </div>
        <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 ml-0.5"></i>
      </button>

      <!-- Dropdown -->
      <div data-dropdown class="hidden absolute right-0 top-full mt-1 w-48 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-xl py-1 z-50">
        <a href="<?= BASE_URL ?>/<?= $rolePrefix ?>/<?= $rolePrefix === 'tenant' ? 'profile' : 'dashboard' ?>"
           class="flex items-center gap-2.5 px-3 py-2 text-sm text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700">
          <i data-lucide="user" class="w-4 h-4"></i> Profil
        </a>
        <?php if ($user['role'] === ROLE_ADMIN): ?>
        <a href="<?= BASE_URL ?>/admin/settings"
           class="flex items-center gap-2.5 px-3 py-2 text-sm text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700">
          <i data-lucide="settings" class="w-4 h-4"></i> Pengaturan
        </a>
        <?php endif; ?>
        <hr class="my-1 border-slate-100 dark:border-slate-700">
        <a href="<?= BASE_URL ?>/auth/logout"
           class="flex items-center gap-2.5 px-3 py-2 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20">
          <i data-lucide="log-out" class="w-4 h-4"></i> Keluar
        </a>
      </div>
    </div>
  </div>
</header>
