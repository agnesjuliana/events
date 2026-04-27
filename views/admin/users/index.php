<?php require_once ROOT_PATH.'/components/layout/head.php'; require_once ROOT_PATH.'/components/layout/sidebar_admin.php'; require_once ROOT_PATH.'/components/layout/header.php'; ?>
<div class="flex h-screen overflow-hidden">
  <div id="main-content" class="flex-1 flex flex-col ml-0 lg:ml-64 transition-all duration-300 overflow-hidden">
    <main class="flex-1 overflow-y-auto pt-16"><div class="p-6 fade-in">

      <?php if($flash): ?>
      <div class="flex items-center gap-3 p-3.5 rounded-xl mb-5 <?=$flash['type']==='error'?'bg-red-50 border border-red-200 text-red-700':'bg-green-50 border border-green-200 text-green-700'?>" data-auto-dismiss="4000">
        <i data-lucide="<?=$flash['type']==='error'?'x-circle':'check-circle'?>" class="w-4 h-4 flex-shrink-0"></i>
        <span class="text-sm"><?=$flash['message']?></span>
      </div>
      <?php endif; ?>

      <div class="page-header">
        <div><h2 class="page-title">Pengguna</h2><p class="page-subtitle">Kelola semua pengguna sistem</p></div>
        <a href="<?=BASE_URL?>/admin/users/create" class="btn btn-primary btn-sm"><i data-lucide="user-plus" class="w-4 h-4"></i> Tambah Pengguna</a>
      </div>

      <!-- Filters -->
      <div class="card mb-4 p-4">
        <form method="GET" class="flex flex-wrap gap-3 items-end">
          <div class="flex-1 min-w-40">
            <label class="form-label text-xs">Cari</label>
            <div class="relative"><div class="absolute inset-y-0 left-3 flex items-center"><i data-lucide="search" class="w-3.5 h-3.5 text-slate-400"></i></div>
            <input type="text" name="search" value="<?=e($_GET['search']??'')?>" placeholder="Nama atau email..." class="form-input pl-8 text-sm py-1.5"></div>
          </div>
          <div>
            <label class="form-label text-xs">Role</label>
            <select name="role" class="form-select text-sm py-1.5">
              <option value="">Semua Role</option>
              <option value="ADMIN" <?=($_GET['role']??'')==='ADMIN'?'selected':''?>>Admin</option>
              <option value="EVENT_ORGANIZER" <?=($_GET['role']??'')==='EVENT_ORGANIZER'?'selected':''?>>PIC Event</option>
              <option value="TENANT" <?=($_GET['role']??'')==='TENANT'?'selected':''?>>Tenant</option>
            </select>
          </div>
          <div>
            <label class="form-label text-xs">Status</label>
            <select name="status" class="form-select text-sm py-1.5">
              <option value="">Semua</option>
              <option value="ACTIVE" <?=($_GET['status']??'')==='ACTIVE'?'selected':''?>>Aktif</option>
              <option value="SUSPENDED" <?=($_GET['status']??'')==='SUSPENDED'?'selected':''?>>Dibekukan</option>
            </select>
          </div>
          <button type="submit" class="btn btn-primary btn-sm"><i data-lucide="filter" class="w-4 h-4"></i> Filter</button>
          <a href="<?=BASE_URL?>/admin/users" class="btn btn-secondary btn-sm">Reset</a>
        </form>
      </div>

      <!-- Table -->
      <div class="card p-0 overflow-hidden">
        <?php if(empty($users)): ?>
        <div class="empty-state py-16"><i data-lucide="users" class="empty-state-icon"></i><p>Tidak ada pengguna ditemukan</p></div>
        <?php else: ?>
        <div class="overflow-x-auto">
          <table class="data-table">
            <thead><tr><th>#</th><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th>Tgl Daftar</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach($users as $i=>$u): $rb=statusBadge($u['status']); ?>
            <tr>
              <td class="text-slate-400 text-xs"><?=$paging['offset']+$i+1?></td>
              <td>
                <div class="flex items-center gap-2.5">
                  <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-xs flex-shrink-0"><?=strtoupper(substr($u['name'],0,1))?></div>
                  <div><p class="font-medium text-sm"><?=e($u['name'])?></p></div>
                </div>
              </td>
              <td class="text-slate-500 text-sm"><?=e($u['email'])?></td>
              <td><?php $rl=['ADMIN'=>'indigo','EVENT_ORGANIZER'=>'emerald','TENANT'=>'orange'][$u['role']]??'gray'; ?><span class="badge badge-<?=$rl?>"><?=e(ROLE_LABELS[$u['role']]??$u['role'])?></span></td>
              <td><span class="badge badge-<?=$rb['color']?>"><?=$rb['label']?></span></td>
              <td class="text-slate-400 text-xs whitespace-nowrap"><?=formatDate($u['created_at'])?></td>
              <td>
                <div class="flex gap-1">
                  <a href="<?=BASE_URL?>/admin/users/<?=$u['id']?>/edit" class="btn btn-ghost btn-sm btn-icon" title="Edit"><i data-lucide="pencil" class="w-3.5 h-3.5"></i></a>
                  <form method="POST" action="<?=BASE_URL?>/admin/users/<?=$u['id']?>/toggle-status" class="inline">
                    <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
                    <button type="submit" class="btn btn-ghost btn-sm btn-icon" title="<?=$u['status']===STATUS_ACTIVE?'Bekukan':'Aktifkan'?>">
                      <i data-lucide="<?=$u['status']===STATUS_ACTIVE?'user-x':'user-check'?>" class="w-3.5 h-3.5 <?=$u['status']===STATUS_ACTIVE?'text-amber-500':'text-green-500'?>"></i>
                    </button>
                  </form>
                  <?php if($u['id']!==Auth::user()['id']): ?>
                  <form method="POST" action="<?=BASE_URL?>/admin/users/<?=$u['id']?>/delete" class="inline">
                    <input type="hidden" name="_csrf" value="<?=csrfToken()?>">
                    <button type="submit" class="btn btn-ghost btn-sm btn-icon text-red-500" title="Hapus" data-confirm="Hapus pengguna <?=e($u['name'])?>? Aksi ini tidak dapat dibatalkan.">
                      <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                    </button>
                  </form>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <!-- Pagination -->
        <?php if($paging['total_pages']>1): ?>
        <div class="flex items-center justify-between px-4 py-3 border-t border-slate-100 dark:border-slate-700">
          <p class="text-xs text-slate-500">Menampilkan <?=$paging['offset']+1?>–<?=min($paging['offset']+$paging['per_page'],$paging['total'])?> dari <?=$paging['total']?> pengguna</p>
          <div class="flex gap-1">
            <?php if($paging['has_prev']): ?><a href="?<?=http_build_query(array_merge($_GET,['page'=>$paging['current']-1]))?>" class="btn btn-secondary btn-sm">← Prev</a><?php endif; ?>
            <span class="btn btn-secondary btn-sm cursor-default"><?=$paging['current']?>/<?=$paging['total_pages']?></span>
            <?php if($paging['has_next']): ?><a href="?<?=http_build_query(array_merge($_GET,['page'=>$paging['current']+1]))?>" class="btn btn-secondary btn-sm">Next →</a><?php endif; ?>
          </div>
        </div>
        <?php endif; ?>
        <?php endif; ?>
      </div>
    </div></main>
  </div>
</div>
<?php require_once ROOT_PATH.'/components/layout/footer.php'; ?>
