<?php http_response_code(404); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>404 — Halaman Tidak Ditemukan</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>body{font-family:'Inter',sans-serif}</style>
</head>
<body class="min-h-screen bg-slate-950 flex items-center justify-center p-4">
<div class="text-center">
  <div class="text-8xl font-black text-slate-800 mb-4">404</div>
  <h1 class="text-2xl font-bold text-white mb-2">Halaman Tidak Ditemukan</h1>
  <p class="text-slate-400 mb-8">Maaf, halaman yang Anda cari tidak ada atau telah dipindahkan.</p>
  <a href="javascript:history.back()" class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 text-white rounded-xl font-medium hover:bg-indigo-700 transition-colors">
    ← Kembali
  </a>
</div>
</body>
</html>
