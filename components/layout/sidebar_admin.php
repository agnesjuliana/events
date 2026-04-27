<?php
/**
 * Admin Sidebar
 * Expects $currentPage variable set in controller (e.g. 'dashboard', 'users', 'events', etc.)
 */
$currentPage ??= '';

$navItems = [
    ['icon' => 'layout-dashboard', 'label' => 'Dashboard',        'page' => 'dashboard',       'href' => '/admin/dashboard'],
    ['icon' => 'users',            'label' => 'Pengguna',          'page' => 'users',            'href' => '/admin/users'],
    ['icon' => 'store',            'label' => 'Tenant',            'page' => 'tenants',          'href' => '/admin/tenants'],
    ['icon' => 'user-check',       'label' => 'Event Organizer',   'page' => 'organizers',       'href' => '/admin/organizers'],
    ['icon' => 'building-2',       'label' => 'Venue',             'page' => 'venues',            'href' => '/admin/venues'],
    ['icon' => 'calendar-check',   'label' => 'Pemesanan Venue',   'page' => 'venue-bookings',   'href' => '/admin/venue-bookings'],
    ['icon' => 'calendar',         'label' => 'Event',             'page' => 'events',           'href' => '/admin/events'],
    ['icon' => 'grid-2x2',         'label' => 'Slot Event',        'page' => 'event-slots',      'href' => '/admin/event-slots'],
    ['icon' => 'clipboard-list',   'label' => 'Pendaftaran',       'page' => 'registrations',    'href' => '/admin/registrations'],
    ['icon' => 'file-check',       'label' => 'Dokumen',           'page' => 'documents',        'href' => '/admin/documents'],
    ['icon' => 'map-pin',          'label' => 'Penugasan Slot',    'page' => 'slot-assignments', 'href' => '/admin/slot-assignments'],
    ['icon' => 'scan-line',        'label' => 'Absensi',           'page' => 'attendance',       'href' => '/admin/attendance'],
    ['icon' => 'bar-chart-2',      'label' => 'Laporan',           'page' => 'reports',          'href' => '/admin/reports'],
];

$bottomItems = [
    ['icon' => 'archive',          'label' => 'Arsip',             'page' => 'archive',          'href' => '/admin/archive'],
    ['icon' => 'activity',         'label' => 'Log Aktivitas',     'page' => 'activity-logs',    'href' => '/admin/activity-logs'],
    ['icon' => 'settings',         'label' => 'Pengaturan',        'page' => 'settings',         'href' => '/admin/settings'],
];
?>
<aside id="sidebar"
       class="fixed left-0 top-0 h-full w-64 z-40 bg-slate-950 dark:bg-slate-950 flex flex-col overflow-hidden border-r border-slate-800 lg:translate-x-0 -translate-x-full lg:translate-x-0 transition-transform duration-300">

  <!-- Logo -->
  <div class="flex items-center gap-3 px-4 h-16 border-b border-slate-800 flex-shrink-0">
    <div class="sidebar-logo-icon w-9 h-9 rounded-xl bg-indigo-500 flex items-center justify-center flex-shrink-0">
      <i data-lucide="zap" class="w-5 h-5 text-white"></i>
    </div>
    <div class="sidebar-logo-text overflow-hidden">
      <div class="text-white font-bold text-sm leading-tight"><?= APP_NAME ?></div>
      <div class="text-slate-400 text-xs">Admin Panel</div>
    </div>
  </div>

  <!-- Nav -->
  <nav class="flex-1 overflow-y-auto py-3 px-2 space-y-0.5">
    <p class="sidebar-group-label text-[10px] font-semibold text-slate-500 uppercase tracking-wider px-2 py-2">
      Menu Utama
    </p>
    <?php foreach ($navItems as $item): ?>
      <a href="<?= BASE_URL . $item['href'] ?>"
         class="nav-item <?= $currentPage === $item['page'] ? 'active' : '' ?>">
        <i data-lucide="<?= $item['icon'] ?>" class="nav-icon"></i>
        <span class="nav-label"><?= $item['label'] ?></span>
      </a>
    <?php endforeach; ?>

    <p class="sidebar-group-label text-[10px] font-semibold text-slate-500 uppercase tracking-wider px-2 py-2 mt-2">
      Sistem
    </p>
    <?php foreach ($bottomItems as $item): ?>
      <a href="<?= BASE_URL . $item['href'] ?>"
         class="nav-item <?= $currentPage === $item['page'] ? 'active' : '' ?>">
        <i data-lucide="<?= $item['icon'] ?>" class="nav-icon"></i>
        <span class="nav-label"><?= $item['label'] ?></span>
      </a>
    <?php endforeach; ?>
  </nav>

  <!-- User info at bottom -->
  <div class="border-t border-slate-800 px-3 py-3 flex-shrink-0">
    <?php $user = Auth::user(); ?>
    <div class="flex items-center gap-3 px-1">
      <div class="w-8 h-8 rounded-full bg-indigo-500 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
        <?= strtoupper(substr($user['name'] ?? 'A', 0, 1)) ?>
      </div>
      <div class="sidebar-logo-text overflow-hidden">
        <div class="text-white text-sm font-semibold leading-tight truncate"><?= e($user['name'] ?? '') ?></div>
        <div class="text-slate-400 text-xs">Super Admin</div>
      </div>
      <a href="<?= BASE_URL ?>/auth/logout"
         class="sidebar-logo-text ml-auto text-slate-500 hover:text-red-400 transition-colors flex-shrink-0"
         title="Keluar">
        <i data-lucide="log-out" class="w-4 h-4"></i>
      </a>
    </div>
  </div>
</aside>

<!-- Mobile overlay -->
<div id="sidebar-overlay" class="fixed inset-0 bg-black/40 z-30 lg:hidden hidden"></div>
