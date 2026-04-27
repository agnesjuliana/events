<?php
/**
 * Register Page — Tenant self-registration
 */
$flash ??= null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Daftar Tenant | <?= APP_NAME ?></title>
  <script>
    (function(){
      const t = localStorage.getItem('theme');
      const d = window.matchMedia('(prefers-color-scheme: dark)').matches;
      if (t === 'dark' || (!t && d)) document.documentElement.classList.add('dark');
    })();
  </script>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>tailwind.config={darkMode:'class',theme:{extend:{fontFamily:{sans:['Inter','system-ui','sans-serif']}}}}</script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/app.css" />
  <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
</head>
<body class="min-h-screen bg-slate-950 flex items-center justify-center p-4 relative overflow-hidden">

<div class="absolute inset-0 overflow-hidden pointer-events-none">
  <div class="absolute -top-40 -right-40 w-96 h-96 bg-orange-600 rounded-full mix-blend-multiply filter blur-3xl opacity-15 animate-pulse"></div>
  <div class="absolute -bottom-40 -left-20 w-96 h-96 bg-indigo-600 rounded-full mix-blend-multiply filter blur-3xl opacity-15 animate-pulse" style="animation-delay:1s"></div>
</div>
<div class="absolute inset-0 opacity-[0.03]"
     style="background-image:linear-gradient(#6366f1 1px,transparent 1px),linear-gradient(90deg,#6366f1 1px,transparent 1px);background-size:40px 40px"></div>

<div class="relative z-10 w-full max-w-lg fade-in">
  <!-- Logo -->
  <div class="text-center mb-6">
    <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-orange-500 mb-3 shadow-lg shadow-orange-500/30">
      <i data-lucide="store" class="w-6 h-6 text-white"></i>
    </div>
    <h1 class="text-xl font-bold text-white"><?= APP_NAME ?></h1>
    <p class="text-slate-400 text-sm">Daftar sebagai Tenant / UMKM</p>
  </div>

  <!-- Card -->
  <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl p-7">
    <h2 class="text-lg font-semibold text-white mb-1">Buat Akun Tenant</h2>
    <p class="text-slate-400 text-sm mb-5">Isi data di bawah untuk mendaftar. Akun akan diverifikasi oleh Admin.</p>

    <?php if ($flash): ?>
      <div class="flex items-start gap-3 p-3.5 rounded-xl mb-5 <?= $flash['type'] === 'error' ? 'bg-red-950 border border-red-800 text-red-300' : 'bg-green-950 border border-green-800 text-green-300' ?>">
        <i data-lucide="<?= $flash['type'] === 'error' ? 'alert-circle' : 'check-circle' ?>" class="w-4 h-4 mt-0.5 flex-shrink-0"></i>
        <span class="text-sm"><?= $flash['message'] ?></span>
      </div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/auth/register" class="space-y-4" id="reg-form">
      <input type="hidden" name="_csrf" value="<?= csrfToken() ?>">

      <div class="grid grid-cols-2 gap-3">
        <!-- Nama Lengkap -->
        <div class="col-span-2">
          <label class="form-label text-slate-300" for="name">Nama Lengkap</label>
          <div class="relative">
            <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none"><i data-lucide="user" class="w-4 h-4 text-slate-500"></i></div>
            <input type="text" name="name" id="name" required placeholder="Nama lengkap penanggung jawab"
                   class="form-input pl-9 bg-slate-800 border-slate-700 text-white placeholder-slate-500 focus:border-orange-500"
                   value="<?= e($_POST['name'] ?? '') ?>">
          </div>
        </div>

        <!-- Email -->
        <div>
          <label class="form-label text-slate-300" for="email">Email</label>
          <div class="relative">
            <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none"><i data-lucide="mail" class="w-4 h-4 text-slate-500"></i></div>
            <input type="email" name="email" id="email" required placeholder="email@contoh.com"
                   class="form-input pl-9 bg-slate-800 border-slate-700 text-white placeholder-slate-500 focus:border-orange-500"
                   value="<?= e($_POST['email'] ?? '') ?>">
          </div>
        </div>

        <!-- Phone -->
        <div>
          <label class="form-label text-slate-300" for="phone">No. Telepon</label>
          <div class="relative">
            <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none"><i data-lucide="phone" class="w-4 h-4 text-slate-500"></i></div>
            <input type="tel" name="phone" id="phone" required placeholder="08xxxxxxxxx"
                   class="form-input pl-9 bg-slate-800 border-slate-700 text-white placeholder-slate-500 focus:border-orange-500"
                   value="<?= e($_POST['phone'] ?? '') ?>">
          </div>
        </div>

        <!-- Nama Usaha -->
        <div class="col-span-2">
          <label class="form-label text-slate-300" for="org_name">Nama Usaha / Organisasi</label>
          <div class="relative">
            <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none"><i data-lucide="building" class="w-4 h-4 text-slate-500"></i></div>
            <input type="text" name="org_name" id="org_name" required placeholder="Nama usaha atau organisasi"
                   class="form-input pl-9 bg-slate-800 border-slate-700 text-white placeholder-slate-500 focus:border-orange-500"
                   value="<?= e($_POST['org_name'] ?? '') ?>">
          </div>
        </div>

        <!-- Address -->
        <div class="col-span-2">
          <label class="form-label text-slate-300" for="address">Alamat</label>
          <textarea name="address" id="address" required rows="2" placeholder="Alamat lengkap usaha"
                    class="form-textarea bg-slate-800 border-slate-700 text-white placeholder-slate-500 focus:border-orange-500 resize-none"><?= e($_POST['address'] ?? '') ?></textarea>
        </div>

        <!-- Password -->
        <div>
          <label class="form-label text-slate-300" for="password">Password</label>
          <div class="relative">
            <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none"><i data-lucide="lock" class="w-4 h-4 text-slate-500"></i></div>
            <input type="password" name="password" id="password" required placeholder="Min. 8 karakter"
                   class="form-input pl-9 bg-slate-800 border-slate-700 text-white placeholder-slate-500 focus:border-orange-500">
          </div>
        </div>

        <!-- Confirm Password -->
        <div>
          <label class="form-label text-slate-300" for="password_confirm">Konfirmasi Password</label>
          <div class="relative">
            <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none"><i data-lucide="lock-keyhole" class="w-4 h-4 text-slate-500"></i></div>
            <input type="password" name="password_confirm" id="password_confirm" required placeholder="Ulangi password"
                   class="form-input pl-9 bg-slate-800 border-slate-700 text-white placeholder-slate-500 focus:border-orange-500">
          </div>
        </div>
      </div>

      <!-- Notice -->
      <div class="flex items-start gap-2.5 bg-orange-950/50 border border-orange-800/40 rounded-xl p-3 mt-1">
        <i data-lucide="info" class="w-4 h-4 text-orange-400 flex-shrink-0 mt-0.5"></i>
        <p class="text-orange-300 text-xs leading-relaxed">
          Setelah mendaftar, akun Anda akan diverifikasi oleh Admin Disporapar sebelum dapat mengikuti event.
        </p>
      </div>

      <button type="submit" id="reg-btn"
              class="w-full btn py-2.5 justify-center text-sm font-semibold text-white"
              style="background:linear-gradient(135deg,#f97316,#ea580c);box-shadow:0 4px 15px rgba(249,115,22,.3)">
        <i data-lucide="user-plus" class="w-4 h-4"></i>
        Buat Akun
      </button>
    </form>

    <p class="text-center text-slate-500 text-sm mt-5">
      Sudah punya akun?
      <a href="<?= BASE_URL ?>/auth/login" class="text-indigo-400 hover:text-indigo-300 font-medium">Masuk di sini</a>
    </p>
  </div>
</div>

<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    if (typeof lucide !== 'undefined') lucide.createIcons();
    document.getElementById('reg-form').addEventListener('submit', function() {
      const btn = document.getElementById('reg-btn');
      btn.disabled = true;
      btn.innerHTML = `<svg class="animate-spin w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg> Memproses...`;
    });
  });
</script>
</body>
</html>
