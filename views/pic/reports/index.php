<?php
require_once ROOT_PATH.'/components/ui/macros.php';
layout_open_pic('reports');
?>
<div class="page-header">
  <div><h2 class="page-title">Laporan</h2><p class="page-subtitle">Statistik event dan pendaftaran milik Anda</p></div>
  <div class="flex gap-2">
    <a href="<?=BASE_URL?>/pic/reports/export?type=events" class="btn btn-secondary btn-sm"><i data-lucide="download" class="w-4 h-4"></i> Export Event</a>
    <a href="<?=BASE_URL?>/pic/reports/export?type=attendance" class="btn btn-secondary btn-sm"><i data-lucide="download" class="w-4 h-4"></i> Export Absensi</a>
  </div>
</div>

<!-- KPI -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
  <?php $kpis=[
    ['label'=>'Total Event','val'=>$stats['my_events'],'sub'=>$stats['approved_events'].' disetujui','icon'=>'calendar','color'=>'indigo'],
    ['label'=>'Total Pendaftar','val'=>$stats['total_regs'],'sub'=>$stats['approved_regs'].' disetujui','icon'=>'clipboard-list','color'=>'emerald'],
    ['label'=>'Slot Terisi','val'=>$stats['booked_slots'].'/'.$stats['total_slots'],'sub'=>($stats['total_slots']>0?round($stats['booked_slots']/$stats['total_slots']*100).'%':'0%').' utilisasi','icon'=>'grid','color'=>'blue'],
    ['label'=>'Tingkat Hadir','val'=>($stats['total_attendance']>0?round($stats['present']/$stats['total_attendance']*100).'%':'N/A'),'sub'=>$stats['present'].' hadir','icon'=>'scan-line','color'=>'purple'],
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

<!-- Charts -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
  <!-- Regs by status -->
  <div class="card">
    <div class="mb-4"><h3 class="font-semibold">Status Pendaftaran</h3><p class="text-xs text-slate-400">Event milik Anda</p></div>
    <canvas id="chartRegStatus" height="220"></canvas>
    <div class="mt-3 space-y-1.5" id="reg-legend"></div>
  </div>
  <!-- Top Events -->
  <div class="card">
    <div class="mb-4"><h3 class="font-semibold">Top Event by Pendaftaran</h3></div>
    <?php if(empty($topEvents)): ?>
    <div class="empty-state py-8"><i data-lucide="bar-chart-2" class="empty-state-icon"></i><p class="text-sm">Belum ada data</p></div>
    <?php else: $maxReg=max(array_column($topEvents,'reg_count'),1); ?>
    <div class="space-y-3">
      <?php foreach($topEvents as $i=>$ev): ?>
      <div>
        <div class="flex justify-between mb-1"><span class="text-sm font-medium truncate max-w-48"><?=e($ev['name'])?></span><span class="text-sm font-bold text-emerald-600"><?=$ev['reg_count']?></span></div>
        <div class="w-full h-2 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
          <div class="h-full rounded-full <?=['bg-emerald-500','bg-indigo-500','bg-blue-500','bg-purple-500','bg-orange-500'][$i%5]?>" style="width:<?=round($ev['reg_count']/$maxReg*100)?>%"></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</div>

<!-- Export Links -->
<div class="card">
  <h3 class="font-semibold mb-3">Unduh Laporan</h3>
  <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
    <?php $exports=[
      ['label'=>'Laporan Event','sub'=>'Semua event Anda beserta statistik pendaftaran','type'=>'events','icon'=>'calendar'],
      ['label'=>'Laporan Absensi','sub'=>'Data kehadiran peserta event Anda','type'=>'attendance','icon'=>'scan-line'],
    ]; foreach($exports as $ex): ?>
    <a href="<?=BASE_URL?>/pic/reports/export?type=<?=$ex['type']?>"
       class="flex items-center gap-3 p-3.5 rounded-xl border border-slate-100 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors group">
      <div class="w-9 h-9 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center flex-shrink-0">
        <i data-lucide="<?=$ex['icon']?>" class="w-4 h-4 text-emerald-600"></i>
      </div>
      <div class="flex-1"><p class="text-sm font-medium group-hover:text-emerald-600"><?=$ex['label']?></p><p class="text-xs text-slate-400"><?=$ex['sub']?></p></div>
      <i data-lucide="download" class="w-4 h-4 text-slate-400 flex-shrink-0"></i>
    </a>
    <?php endforeach; ?>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded',function(){
  const isDark = document.documentElement.classList.contains('dark');
  const regData = <?=json_encode($regsByStatus??[])?>;
  const statusMap={PENDING:{label:'Menunggu',color:'#f59e0b'},APPROVED:{label:'Disetujui',color:'#10b981'},REJECTED:{label:'Ditolak',color:'#ef4444'},CANCELLED:{label:'Dibatalkan',color:'#94a3b8'}};
  const labels=regData.map(d=>statusMap[d.registration_status]?.label||d.registration_status);
  const counts=regData.map(d=>parseInt(d.cnt));
  const colors=regData.map(d=>statusMap[d.registration_status]?.color||'#6366f1');

  new Chart(document.getElementById('chartRegStatus'),{
    type:'doughnut',
    data:{labels,datasets:[{data:counts,backgroundColor:colors,borderWidth:0,hoverOffset:4}]},
    options:{responsive:true,cutout:'65%',plugins:{legend:{display:false},tooltip:{backgroundColor:'#1e293b',titleColor:'#f1f5f9',bodyColor:'#94a3b8',padding:10,cornerRadius:8}}}
  });

  const legend=document.getElementById('reg-legend');
  if(legend&&labels.length){
    legend.innerHTML=regData.map((d,i)=>`
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-2"><div class="w-2.5 h-2.5 rounded-full" style="background:${colors[i]}"></div><span class="text-xs text-slate-500">${labels[i]}</span></div>
        <span class="text-xs font-medium">${counts[i]}</span>
      </div>`).join('');
  }
});
</script>

<?php layout_close(); ?>