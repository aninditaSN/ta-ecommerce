<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $page_title ?? 'Admin - Toko Indah' ?></title>

  <!-- TailwindCSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Toastify -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
  <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

  <!-- Pusher -->
  <script src="https://js.pusher.com/8.2/pusher.min.js"></script>

  <style>
    body { background: linear-gradient(to bottom right, #ffe4ec, #fce7f3); }
    .sidebar { background: linear-gradient(to bottom, #ec4899, #f9a8d4); }
    .sidebar a.active { background-color: rgba(255,255,255,0.3); font-weight: bold; }
  </style>
</head>
<body class="min-h-screen flex font-sans text-gray-800">
