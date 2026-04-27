<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_admin('reports');
?>
<div class="page-header">
  <div><h2 class="page-title">Laporan & Statistik</h2><p class="page-subtitle">Overview performa sistem secara keseluruhan</p></div>
  <div class="flex gap-2">
    <a href="<?=BASE_URL?>/admin/reports/export?type=events" class="btn btn-secondary btn-sm"><i data-lucide="download" class="w-4 h-4"></i> Export Event</a>
    <a href="<?=BASE_URL?>/admin/reports/export?type=tenants" class="btn btn-secondary btn-sm"><i data-lucide="download" class="w-4 h-4"></i> Export Tenant</a>
    <a href="<?=BASE_URL?>/admin/reports/export?type=attendance" class="btn btn-secondary btn-sm"><i data-lucide="download" class="w-4 h-4"></i> Export Absensi</a>
  </div>
</div>

<!-- KPI Stats -->
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
  <?php
  $kpis=[
    ['label'=>'Total Event','val'=>$stats['total_events'],'sub'=>$stats['completed_events'].' selesai','icon'=>'calendar','color'=>'indigo'],
    ['label'=>'Total Tenant','val'=>$stats['total_tenants'],'sub'=>$stats['verified_tenants'].' terverifikasi','icon'=>'store','color'=>'orange'],
    ['label'=>'Pendaftaran','val'=>$stats['total_regs'],'sub'=>$stats['approved_regs'].' disetujui','icon'=>'clipboard-list','color'=>'emerald'],
    ['label'=>'Slot Terisi','val'=>$stats['booked_slots'].'/'.$stats['total_slots'],'sub'=>($stats['total_slots']>0?round($stats['booked_slots']/$stats['total_slots']*100).'%':'0%').' utilitas','icon'=>'grid','color'=>'purple'],
    ['label'=>'Tingkat Hadir','val'=>($stats['total_attendance']>0?round($stats['present']/$stats['total_attendance']*100).'%':'N/A'),'sub'=>$stats['present'].' dari '.$stats['total_attendance'],'icon'=>'scan-line','color'=>'blue'],
  ];
  foreach($kpis as $k): ?>
  <div class="stat-card">
    <div class="stat-icon bg-<?=$k['color']?>-100 dark:bg-<?=$k['color']?>-900/30">
      <i data-lucide="<?=$k['icon']?>" class="w-5 h-5 text-<?=$k['color']?>-600 dark:text-<?=$k['color']?>-400"></i>
    </div>
    <div>
      <p class="text-xs text-slate-500 font-medium"><?=$k['label']?></p>
      <p class="text-2xl font-bold text-slate-800 dark:text-slate-100"><?=$k['val']?></p>
      <p class="text-xs text-slate-400 mt-0.5"><?=$k['sub']?></p>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

  <!-- Event Trend (12 months) -->
  <div class="card lg:col-span-2">
    <div class="flex items-center justify-between mb-4">
      <div><h3 class="font-semibold">Trend Pembuatan Event</h3><p class="text-xs text-slate-400">12 bulan terakhir</p></div>
    </div>
    <canvas id="chartEventTrend" height="160"></canvas>
  </div>

  <!-- Registrations by Status Doughnut -->
  <div class="card">
    <div class="mb-4"><h3 class="font-semibold">Status Pendaftaran</h3><p class="text-xs text-slate-400">Distribusi</p></div>
    <canvas id="chartRegStatus" height="200"></canvas>
    <div class="mt-4 space-y-1.5" id="reg-legend"></div>
  </div>
</div>

<!-- Top Events + Registrations -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

  <!-- Top Events by Registration -->
  <div class="card">
    <div class="flex items-center justify-between mb-4">
      <h3 class="font-semibold">Top Event (by Pendaftaran)</h3>
    </div>
    <?php if(empty($topEvents)): ?>
    <div class="empty-state py-8"><i data-lucide="bar-chart-2" class="empty-state-icon"></i><p class="text-sm">Belum ada data</p></div>
    <?php else: ?>
    <div class="space-y-3">
      <?php $maxReg=max(array_column($topEvents,'reg_count'),1); foreach($topEvents as $i=>$ev): ?>
      <div>
        <div class="flex items-center justify-between mb-1">
          <span class="text-sm font-medium text-slate-700 dark:text-slate-200 truncate max-w-60"><?=e($ev['name'])?></span>
          <span class="text-sm font-bold text-indigo-600"><?=$ev['reg_count']?></span>
        </div>
        <div class="relative w-full h-2 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
          <div class="absolute inset-y-0 left-0 rounded-full <?=['bg-indigo-500','bg-purple-500','bg-emerald-500','bg-orange-500','bg-blue-500'][$i%5]?>"
               style="width:<?=round($ev['reg_count']/$maxReg*100)?>%"></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <!-- Quick Links -->
  <div class="card">
    <h3 class="font-semibold mb-4">Export Laporan</h3>
    <div class="space-y-2">
      <?php $exports=[
        ['label'=>'Laporan Event Lengkap','sub'=>'Semua event beserta organizer, slot, dan pendaftaran','type'=>'events','icon'=>'calendar'],
        ['label'=>'Laporan Tenant','sub'=>'Daftar tenant beserta status verifikasi','type'=>'tenants','icon'=>'store'],
        ['label'=>'Laporan Absensi','sub'=>'Data kehadiran tenant per event','type'=>'attendance','icon'=>'scan-line'],
      ]; foreach($exports as $e): ?>
      <a href="<?=BASE_URL?>/admin/reports/export?type=<?=$e['type']?>"
         class="flex items-center gap-3 p-3.5 rounded-xl border border-slate-100 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors group">
        <div class="w-9 h-9 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center flex-shrink-0">
          <i data-lucide="<?=$e['icon']?>" class="w-4 h-4 text-emerald-600 dark:text-emerald-400"></i>
        </div>
        <div class="flex-1 min-w-0">
          <p class="text-sm font-medium text-slate-700 dark:text-slate-200 group-hover:text-indigo-600"><?=$e['label']?></p>
          <p class="text-xs text-slate-400 truncate"><?=$e['sub']?></p>
        </div>
        <i data-lucide="download" class="w-4 h-4 text-slate-400 flex-shrink-0"></i>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const isDark = document.documentElement.classList.contains('dark');
  const grid = isDark ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.05)';
  const tick = isDark ? '#94a3b8' : '#64748b';

  // Event Trend
  const trendData = <?=json_encode($eventsByMonth??[])?>;
  const months=['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
  const tLabels = trendData.map(d=>{const[y,m]=d.m.split('-');return months[parseInt(m)-1]+" '"+y.slice(2);});
  const tCounts = trendData.map(d=>parseInt(d.cnt));

  new Chart(document.getElementById('chartEventTrend'), {
    type:'line',
    data:{
      labels:tLabels.length?tLabels:months,
      datasets:[{
        label:'Event Dibuat',
        data:tCounts.length?tCounts:Array(12).fill(0),
        borderColor:'#6366f1',
        backgroundColor:'rgba(99,102,241,0.1)',
        borderWidth:2.5,
        pointBackgroundColor:'#6366f1',
        pointRadius:4,
        pointHoverRadius:6,
        fill:true,
        tension:0.4,
      }]
    },
    options:{
      responsive:true,
      plugins:{legend:{display:false},tooltip:{backgroundColor:'#1e293b',titleColor:'#f1f5f9',bodyColor:'#94a3b8',padding:10,cornerRadius:8}},
      scales:{
        x:{grid:{color:grid},ticks:{color:tick,font:{size:11}}},
        y:{beginAtZero:true,grid:{color:grid},ticks:{color:tick,font:{size:11},precision:0}}
      }
    }
  });

  // Reg Status Doughnut
  const regData = <?=json_encode($regsByStatus??[])?>;
  const statusMap={PENDING:{label:'Menunggu',color:'#f59e0b'},APPROVED:{label:'Disetujui',color:'#10b981'},REJECTED:{label:'Ditolak',color:'#ef4444'},CANCELLED:{label:'Dibatalkan',color:'#94a3b8'}};
  const dsLabels=regData.map(d=>statusMap[d.registration_status]?.label||d.registration_status);
  const dsCounts=regData.map(d=>parseInt(d.cnt));
  const dsColors=regData.map(d=>statusMap[d.registration_status]?.color||'#6366f1');

  new Chart(document.getElementById('chartRegStatus'),{
    type:'doughnut',
    data:{labels:dsLabels,datasets:[{data:dsCounts,backgroundColor:dsColors,borderWidth:0,hoverOffset:4}]},
    options:{
      responsive:true,cutout:'65%',
      plugins:{legend:{display:false},tooltip:{backgroundColor:'#1e293b',titleColor:'#f1f5f9',bodyColor:'#94a3b8',padding:10,cornerRadius:8}}
    }
  });

  // Custom legend
  const legend=document.getElementById('reg-legend');
  if(legend && dsLabels.length){
    legend.innerHTML=regData.map((d,i)=>`
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-2">
          <div class="w-2.5 h-2.5 rounded-full flex-shrink-0" style="background:${dsColors[i]}"></div>
          <span class="text-xs text-slate-500">${dsLabels[i]}</span>
        </div>
        <span class="text-xs font-medium">${dsCounts[i]}</span>
      </div>`).join('');
  }
});
</script>

<?php layout_close(); ?>