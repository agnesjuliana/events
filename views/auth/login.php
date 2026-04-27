<?php
/**
 * Login Page
 */
$pageTitle = 'Masuk';
$flash ??= null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login | <?= APP_NAME ?></title>
  <script>
    (function(){
      const t = localStorage.getItem('theme');
      const d = window.matchMedia('(prefers-color-scheme: dark)').matches;
      if (t === 'dark' || (!t && d)) document.documentElement.classList.add('dark');
    })();
  </script>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: { extend: { fontFamily: { sans: ['Inter','system-ui','sans-serif'] } } }
    }
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/app.css" />
  <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
</head>
<body class="min-h-screen bg-slate-950 flex items-center justify-center p-4 relative overflow-hidden">

<!-- Background gradient blobs -->
<div class="absolute inset-0 overflow-hidden pointer-events-none">
  <div class="absolute -top-40 -left-40 w-96 h-96 bg-indigo-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse"></div>
  <div class="absolute -bottom-40 -right-20 w-96 h-96 bg-purple-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse" style="animation-delay:1s"></div>
  <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-blue-600 rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-pulse" style="animation-delay:.5s"></div>
</div>

<!-- Grid pattern -->
<div class="absolute inset-0 opacity-[0.03]"
     style="background-image: linear-gradient(#6366f1 1px,transparent 1px),linear-gradient(90deg,#6366f1 1px,transparent 1px);background-size:40px 40px"></div>

<div class="relative z-10 w-full max-w-md fade-in">
  <!-- Logo -->
  <div class="text-center mb-8">
    <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-indigo-600 mb-4 shadow-lg shadow-indigo-500/30">
      <i data-lucide="zap" class="w-7 h-7 text-white"></i>
    </div>
    <h1 class="text-2xl font-bold text-white"><?= APP_NAME ?></h1>
    <p class="text-slate-400 text-sm mt-1">Event & Venue Management System</p>
  </div>

  <!-- Card -->
  <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl p-8">
    <h2 class="text-xl font-semibold text-white mb-1">Selamat Datang</h2>
    <p class="text-slate-400 text-sm mb-6">Masuk ke akun Anda untuk melanjutkan</p>

    <!-- Flash Message -->
    <?php if ($flash): ?>
      <div class="flex items-start gap-3 p-3.5 rounded-xl mb-5 <?= $flash['type'] === 'error' ? 'bg-red-950 border border-red-800 text-red-300' : 'bg-green-950 border border-green-800 text-green-300' ?>">
        <i data-lucide="<?= $flash['type'] === 'error' ? 'alert-circle' : 'check-circle' ?>" class="w-4 h-4 mt-0.5 flex-shrink-0"></i>
        <span class="text-sm"><?= $flash['message'] ?></span>
      </div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/auth/login" class="space-y-4" id="login-form">
      <input type="hidden" name="_csrf" value="<?= csrfToken() ?>">

      <!-- Email -->
      <div>
        <label class="form-label text-slate-300" for="email">Email</label>
        <div class="relative">
          <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
            <i data-lucide="mail" class="w-4 h-4 text-slate-500"></i>
          </div>
          <input type="email" name="email" id="email" required
                 placeholder="nama@email.com"
                 class="form-input pl-9 bg-slate-800 border-slate-700 text-white placeholder-slate-500 focus:border-indigo-500"
                 value="<?= e($_POST['email'] ?? '') ?>">
        </div>
      </div>

      <!-- Password -->
      <div>
        <label class="form-label text-slate-300" for="password">Password</label>
        <div class="relative">
          <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
            <i data-lucide="lock" class="w-4 h-4 text-slate-500"></i>
          </div>
          <input type="password" name="password" id="password" required
                 placeholder="••••••••"
                 class="form-input pl-9 pr-10 bg-slate-800 border-slate-700 text-white placeholder-slate-500 focus:border-indigo-500">
          <button type="button" onclick="togglePwd()" class="absolute inset-y-0 right-3 flex items-center text-slate-500 hover:text-slate-300">
            <i data-lucide="eye" class="w-4 h-4" id="pwd-eye"></i>
          </button>
        </div>
      </div>

      <!-- Submit -->
      <button type="submit" id="login-btn"
              class="w-full btn btn-primary py-2.5 justify-center text-sm font-semibold mt-2"
              style="background:linear-gradient(135deg,#6366f1,#4f46e5);box-shadow:0 4px 15px rgba(99,102,241,.3)">
        <i data-lucide="log-in" class="w-4 h-4"></i>
        Masuk ke Sistem
      </button>
    </form>

    <!-- Divider -->
    <div class="flex items-center gap-3 my-5">
      <div class="flex-1 h-px bg-slate-800"></div>
      <span class="text-slate-600 text-xs">belum punya akun?</span>
      <div class="flex-1 h-px bg-slate-800"></div>
    </div>

    <a href="<?= BASE_URL ?>/auth/register"
       class="w-full btn btn-secondary justify-center text-sm border-slate-700 text-slate-300 hover:bg-slate-800 hover:text-white">
      <i data-lucide="user-plus" class="w-4 h-4"></i>
      Daftar sebagai Tenant
    </a>
  </div>

  <!-- Demo hint -->
  <p class="text-center text-slate-600 text-xs mt-4">
    Demo Admin: <span class="text-slate-400">admin@disporapar.go.id</span> /
    <span class="text-slate-400">Admin@123</span>
  </p>
</div>

<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    if (typeof lucide !== 'undefined') lucide.createIcons();
    // Update theme icons
    updateThemeIcon(document.documentElement.classList.contains('dark'));

    // Submit loading state
    document.getElementById('login-form').addEventListener('submit', function() {
      const btn = document.getElementById('login-btn');
      btn.disabled = true;
      btn.innerHTML = `<svg class="animate-spin w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg> Memproses...`;
    });
  });

  function togglePwd() {
    const input = document.getElementById('password');
    const icon  = document.getElementById('pwd-eye');
    if (input.type === 'password') {
      input.type = 'text';
      icon.setAttribute('data-lucide', 'eye-off');
    } else {
      input.type = 'password';
      icon.setAttribute('data-lucide', 'eye');
    }
    if (typeof lucide !== 'undefined') lucide.createIcons();
  }
</script>
</body>
</html>
