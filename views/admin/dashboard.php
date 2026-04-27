<?php
/**
 * Admin Dashboard View
 */
require_once ROOT_PATH . '/components/layout/head.php';
require_once ROOT_PATH . '/components/layout/sidebar_admin.php';
require_once ROOT_PATH . '/components/layout/header.php';
?>

<!-- Main Layout -->
<div class="flex h-screen overflow-hidden">
  <!-- Sidebar already rendered above -->

  <!-- Main Content -->
  <div id="main-content" class="flex-1 flex flex-col ml-0 lg:ml-64 transition-all duration-300 overflow-hidden">
    <!-- Header already rendered above -->

    <!-- Page Body -->
    <main class="flex-1 overflow-y-auto pt-16">
      <div class="p-6 fade-in">

        <!-- ── Page Header ───────────────────────────────────── -->
        <div class="page-header">
          <div>
            <h2 class="page-title">Dashboard</h2>
            <p class="page-subtitle">Selamat datang, <?= e(Auth::user()['name'] ?? '') ?>! Berikut ringkasan sistem hari ini.</p>
          </div>
          <div class="flex gap-2">
            <a href="<?= BASE_URL ?>/admin/reports" class="btn btn-secondary btn-sm">
              <i data-lucide="bar-chart-2" class="w-4 h-4"></i> Laporan Lengkap
            </a>
          </div>
        </div>

        <!-- ── Stats Cards Row 1 ─────────────────────────────── -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
          <!-- Total Events -->
          <div class="stat-card">
            <div class="stat-icon bg-indigo-100 dark:bg-indigo-900/40">
              <i data-lucide="calendar" class="w-5 h-5 text-indigo-600 dark:text-indigo-400"></i>
            </div>
            <div>
              <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">Total Event</p>
              <p class="text-2xl font-bold text-slate-800 dark:text-slate-100"><?= $stats['total_events'] ?></p>
              <?php if($stats['ongoing_events']>0): ?>
                <span class="badge badge-blue text-[11px]"><?= $stats['ongoing_events'] ?> berlangsung</span>
              <?php endif; ?>
            </div>
          </div>

          <!-- Total Tenants -->
          <div class="stat-card">
            <div class="stat-icon bg-orange-100 dark:bg-orange-900/40">
              <i data-lucide="store" class="w-5 h-5 text-orange-600 dark:text-orange-400"></i>
            </div>
            <div>
              <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">Total Tenant</p>
              <p class="text-2xl font-bold text-slate-800 dark:text-slate-100"><?= $stats['total_tenants'] ?></p>
              <?php if($stats['pending_tenants']>0): ?>
                <span class="badge badge-yellow text-[11px]"><?= $stats['pending_tenants'] ?> menunggu</span>
              <?php endif; ?>
            </div>
          </div>

          <!-- Total Registrations -->
          <div class="stat-card">
            <div class="stat-icon bg-emerald-100 dark:bg-emerald-900/40">
              <i data-lucide="clipboard-list" class="w-5 h-5 text-emerald-600 dark:text-emerald-400"></i>
            </div>
            <div>
              <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">Pendaftaran</p>
              <p class="text-2xl font-bold text-slate-800 dark:text-slate-100"><?= $stats['total_registrations'] ?></p>
              <?php if($stats['pending_regs']>0): ?>
                <span class="badge badge-yellow text-[11px]"><?= $stats['pending_regs'] ?> menunggu</span>
              <?php endif; ?>
            </div>
          </div>

          <!-- Venues -->
          <div class="stat-card">
            <div class="stat-icon bg-purple-100 dark:bg-purple-900/40">
              <i data-lucide="building-2" class="w-5 h-5 text-purple-600 dark:text-purple-400"></i>
            </div>
            <div>
              <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">Venue</p>
              <p class="text-2xl font-bold text-slate-800 dark:text-slate-100"><?= $stats['total_venues'] ?></p>
              <?php if($stats['pending_bookings']>0): ?>
                <span class="badge badge-yellow text-[11px]"><?= $stats['pending_bookings'] ?> booking menunggu</span>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <!-- ── Stats Row 2 ───────────────────────────────────── -->
        <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
          <div class="stat-card">
            <div class="stat-icon bg-blue-100 dark:bg-blue-900/40">
              <i data-lucide="user-check" class="w-5 h-5 text-blue-600 dark:text-blue-400"></i>
            </div>
            <div>
              <p class="text-xs text-slate-500 font-medium">Event Organizer</p>
              <p class="text-2xl font-bold text-slate-800 dark:text-slate-100"><?= $stats['total_organizers'] ?></p>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon bg-red-100 dark:bg-red-900/40">
              <i data-lucide="file-x" class="w-5 h-5 text-red-600 dark:text-red-400"></i>
            </div>
            <div>
              <p class="text-xs text-slate-500 font-medium">Dokumen Menunggu</p>
              <p class="text-2xl font-bold text-slate-800 dark:text-slate-100"><?= $stats['pending_docs'] ?></p>
              <?php if($stats['pending_docs']>0): ?>
                <a href="<?= BASE_URL ?>/admin/documents" class="text-xs text-indigo-500 hover:underline">Verifikasi →</a>
              <?php endif; ?>
            </div>
          </div>
          <div class="stat-card col-span-2 lg:col-span-1">
            <div class="stat-icon bg-slate-100 dark:bg-slate-700">
              <i data-lucide="activity" class="w-5 h-5 text-slate-600 dark:text-slate-400"></i>
            </div>
            <div>
              <p class="text-xs text-slate-500 font-medium">Pengguna Sistem</p>
              <p class="text-2xl font-bold text-slate-800 dark:text-slate-100">
                <?= (int)(Database::fetch("SELECT COUNT(*) as c FROM users WHERE deleted_at IS NULL")['c'] ?? 0) ?>
              </p>
            </div>
          </div>
        </div>

        <!-- ── Action Required Banner ────────────────────────── -->
        <?php if($stats['pending_tenants']>0||$stats['pending_regs']>0||$stats['pending_bookings']>0||$stats['pending_docs']>0): ?>
        <div class="bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 rounded-xl p-4 mb-6 flex items-center gap-3 flex-wrap">
          <div class="flex items-center gap-2 text-amber-700 dark:text-amber-300">
            <i data-lucide="triangle-alert" class="w-4 h-4"></i>
            <span class="font-semibold text-sm">Perlu Tindakan:</span>
          </div>
          <div class="flex gap-2 flex-wrap">
            <?php if($stats['pending_tenants']>0): ?>
              <a href="<?= BASE_URL ?>/admin/tenants?status=PENDING" class="badge badge-yellow hover:opacity-80 transition-opacity">
                <?= $stats['pending_tenants'] ?> Tenant Menunggu
              </a>
            <?php endif; ?>
            <?php if($stats['pending_regs']>0): ?>
              <a href="<?= BASE_URL ?>/admin/registrations?status=PENDING" class="badge badge-yellow hover:opacity-80">
                <?= $stats['pending_regs'] ?> Pendaftaran
              </a>
            <?php endif; ?>
            <?php if($stats['pending_bookings']>0): ?>
              <a href="<?= BASE_URL ?>/admin/venue-bookings?status=PENDING" class="badge badge-yellow hover:opacity-80">
                <?= $stats['pending_bookings'] ?> Booking Venue
              </a>
            <?php endif; ?>
            <?php if($stats['pending_docs']>0): ?>
              <a href="<?= BASE_URL ?>/admin/documents?status=PENDING" class="badge badge-yellow hover:opacity-80">
                <?= $stats['pending_docs'] ?> Dokumen
              </a>
            <?php endif; ?>
          </div>
        </div>
        <?php endif; ?>

        <!-- ── Main Content Grid ─────────────────────────────── -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

          <!-- Event Chart -->
          <div class="card lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
              <div>
                <h3 class="font-semibold text-slate-800 dark:text-slate-100">Event per Bulan</h3>
                <p class="text-xs text-slate-400">6 bulan terakhir</p>
              </div>
              <i data-lucide="trending-up" class="w-4 h-4 text-slate-400"></i>
            </div>
            <canvas id="eventsChart" height="180"></canvas>
          </div>

          <!-- Quick Actions -->
          <div class="card">
            <h3 class="font-semibold text-slate-800 dark:text-slate-100 mb-4">Aksi Cepat</h3>
            <div class="space-y-2">
              <a href="<?= BASE_URL ?>/admin/users/create" class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors group">
                <div class="w-8 h-8 rounded-lg bg-indigo-100 dark:bg-indigo-900/40 flex items-center justify-center">
                  <i data-lucide="user-plus" class="w-4 h-4 text-indigo-600 dark:text-indigo-400"></i>
                </div>
                <span class="text-sm text-slate-600 dark:text-slate-300 group-hover:text-slate-800 dark:group-hover:text-white font-medium">Tambah Pengguna</span>
                <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 ml-auto"></i>
              </a>
              <a href="<?= BASE_URL ?>/admin/venues/create" class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors group">
                <div class="w-8 h-8 rounded-lg bg-purple-100 dark:bg-purple-900/40 flex items-center justify-center">
                  <i data-lucide="building-2" class="w-4 h-4 text-purple-600 dark:text-purple-400"></i>
                </div>
                <span class="text-sm text-slate-600 dark:text-slate-300 group-hover:text-white font-medium">Tambah Venue</span>
                <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 ml-auto"></i>
              </a>
              <a href="<?= BASE_URL ?>/admin/tenants?status=PENDING" class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors group">
                <div class="w-8 h-8 rounded-lg bg-orange-100 dark:bg-orange-900/40 flex items-center justify-center">
                  <i data-lucide="badge-check" class="w-4 h-4 text-orange-600 dark:text-orange-400"></i>
                </div>
                <span class="text-sm text-slate-600 dark:text-slate-300 group-hover:text-white font-medium">Verifikasi Tenant</span>
                <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 ml-auto"></i>
              </a>
              <a href="<?= BASE_URL ?>/admin/attendance" class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors group">
                <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/40 flex items-center justify-center">
                  <i data-lucide="scan-line" class="w-4 h-4 text-emerald-600 dark:text-emerald-400"></i>
                </div>
                <span class="text-sm text-slate-600 dark:text-slate-300 group-hover:text-white font-medium">Kelola Absensi</span>
                <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 ml-auto"></i>
              </a>
              <a href="<?= BASE_URL ?>/admin/reports" class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors group">
                <div class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900/40 flex items-center justify-center">
                  <i data-lucide="bar-chart-2" class="w-4 h-4 text-blue-600 dark:text-blue-400"></i>
                </div>
                <span class="text-sm text-slate-600 dark:text-slate-300 group-hover:text-white font-medium">Lihat Laporan</span>
                <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 ml-auto"></i>
              </a>
            </div>
          </div>

          <!-- Recent Events Table -->
          <div class="card lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
              <h3 class="font-semibold text-slate-800 dark:text-slate-100">Event Terbaru</h3>
              <a href="<?= BASE_URL ?>/admin/events" class="text-xs text-indigo-500 hover:underline">Lihat semua →</a>
            </div>
            <?php if(empty($recentEvents)): ?>
              <div class="empty-state py-8">
                <i data-lucide="calendar-x" class="empty-state-icon"></i>
                <p class="text-sm">Belum ada event</p>
              </div>
            <?php else: ?>
            <div class="overflow-x-auto -mx-6">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Nama Event</th>
                    <th>Organizer</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach($recentEvents as $ev): ?>
                  <tr>
                    <td>
                      <a href="<?= BASE_URL ?>/admin/events/<?= $ev['id'] ?>" class="font-medium text-indigo-600 dark:text-indigo-400 hover:underline">
                        <?= e(truncate($ev['name'],35)) ?>
                      </a>
                    </td>
                    <td class="text-slate-500 text-xs"><?= e($ev['organizer_name']??'-') ?></td>
                    <td class="text-slate-500 text-xs whitespace-nowrap"><?= formatDate($ev['event_start']) ?></td>
                    <td>
                      <?php $b=statusBadge($ev['status']); ?>
                      <span class="badge badge-<?= $b['color'] ?>"><?= $b['label'] ?></span>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
            <?php endif; ?>
          </div>

          <!-- Pending Tenants -->
          <div class="card">
            <div class="flex items-center justify-between mb-4">
              <h3 class="font-semibold text-slate-800 dark:text-slate-100">Tenant Menunggu</h3>
              <a href="<?= BASE_URL ?>/admin/tenants?status=PENDING" class="text-xs text-indigo-500 hover:underline">Lihat semua →</a>
            </div>
            <?php if(empty($pendingTenants)): ?>
              <div class="empty-state py-6">
                <i data-lucide="check-circle" class="w-8 h-8 mx-auto mb-2 opacity-30"></i>
                <p class="text-sm text-slate-500">Tidak ada tenant yang menunggu</p>
              </div>
            <?php else: ?>
            <div class="space-y-2.5">
              <?php foreach($pendingTenants as $t): ?>
              <a href="<?= BASE_URL ?>/admin/tenants/<?= $t['id'] ?>"
                 class="flex items-center gap-3 p-2.5 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                <div class="w-8 h-8 rounded-full bg-orange-100 dark:bg-orange-900/40 flex items-center justify-center flex-shrink-0 text-orange-600 font-bold text-xs">
                  <?= strtoupper(substr($t['organization_name'],0,1)) ?>
                </div>
                <div class="min-w-0">
                  <p class="text-sm font-medium text-slate-700 dark:text-slate-200 truncate"><?= e($t['organization_name']) ?></p>
                  <p class="text-xs text-slate-400 truncate"><?= e($t['email']) ?></p>
                </div>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400 flex-shrink-0 ml-auto"></i>
              </a>
              <?php endforeach; ?>
            </div>
            <?php endif; ?>
          </div>

          <!-- Recent Activity Logs -->
          <div class="card lg:col-span-3">
            <div class="flex items-center justify-between mb-4">
              <h3 class="font-semibold text-slate-800 dark:text-slate-100">Aktivitas Terbaru</h3>
              <a href="<?= BASE_URL ?>/admin/activity-logs" class="text-xs text-indigo-500 hover:underline">Lihat semua →</a>
            </div>
            <?php if(empty($activityLogs)): ?>
              <div class="empty-state"><p class="text-sm">Belum ada aktivitas</p></div>
            <?php else: ?>
            <div class="space-y-0">
              <?php foreach($activityLogs as $log): ?>
              <div class="flex items-start gap-3 py-2.5 border-b border-slate-100 dark:border-slate-700 last:border-0">
                <div class="w-7 h-7 rounded-full bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                  <i data-lucide="activity" class="w-3.5 h-3.5 text-indigo-500"></i>
                </div>
                <div class="flex-1 min-w-0">
                  <p class="text-sm text-slate-700 dark:text-slate-200">
                    <span class="font-medium"><?= e($log['user_name']) ?></span>
                    <span class="text-slate-500"> — <?= e($log['description'] ?: $log['action']) ?></span>
                  </p>
                  <p class="text-xs text-slate-400"><?= timeAgo($log['created_at']) ?> · <?= e(ucfirst(strtolower($log['module']))) ?></p>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
            <?php endif; ?>
          </div>

        </div><!-- /.grid -->
      </div><!-- /.p-6 -->
    </main>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // Events Chart
  const ctx = document.getElementById('eventsChart')?.getContext('2d');
  if (!ctx) return;

  const chartData = <?= json_encode($chartData) ?>;
  const labels = chartData.map(d => {
    const [y, m] = d.month.split('-');
    const months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    return months[parseInt(m)-1] + ' ' + y;
  });
  const counts = chartData.map(d => parseInt(d.count));

  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: labels.length ? labels : ['Jan','Feb','Mar','Apr','Mei','Jun'],
      datasets: [{
        label: 'Event Dibuat',
        data: counts.length ? counts : [0,0,0,0,0,0],
        backgroundColor: 'rgba(99,102,241,0.15)',
        borderColor: '#6366f1',
        borderWidth: 2,
        borderRadius: 6,
        borderSkipped: false,
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: '#1e293b',
          titleColor: '#f1f5f9',
          bodyColor: '#94a3b8',
          padding: 10,
          cornerRadius: 8,
        }
      },
      scales: {
        x: { grid: { display:false }, ticks: { color:'#94a3b8', font: { size:11 } } },
        y: { beginAtZero:true, grid: { color:'rgba(148,163,184,0.1)' }, ticks: { color:'#94a3b8', font:{size:11}, precision:0 } }
      }
    }
  });
});
</script>

<?php require_once ROOT_PATH . '/components/layout/footer.php'; ?>
