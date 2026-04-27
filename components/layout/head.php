<?php
/**
 * Main HTML head — include at the top of every page
 * @param string $title   Page title (before "| Disporapar")
 * @param string $bodyClass  Extra body classes
 */
$pageTitle ??= 'Dashboard';
?>
<!DOCTYPE html>
<html lang="id" class="<?= (localStorage_php_helper() === 'dark') ? 'dark' : '' ?>">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Sistem Manajemen Event & Venue Disporapar" />
  <title><?= e($pageTitle) ?> | <?= APP_NAME ?></title>

  <!-- Tailwind CSS CDN -->
  <script>
    // Apply dark mode immediately to avoid flash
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
      theme: {
        extend: {
          colors: {
            primary: { DEFAULT: '#4f46e5', 50: '#eef2ff', 100: '#e0e7ff', 500: '#6366f1', 600: '#4f46e5', 700: '#4338ca', 800: '#3730a3' },
            brand:   { DEFAULT: '#4f46e5' }
          },
          fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] }
        }
      }
    }
  </script>

  <!-- App CSS -->
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/app.css" />

  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

  <!-- Chart.js (for reports/dashboards) -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
</head>
<body class="bg-slate-50 dark:bg-slate-900 text-slate-900 dark:text-slate-100 antialiased">

<!-- Toast container -->
<div id="toast-container"></div>

<?php

function localStorage_php_helper(): string { return ''; } // placeholder, theme set via JS
