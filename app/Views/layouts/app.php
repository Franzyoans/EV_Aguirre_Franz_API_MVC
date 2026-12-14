<?php
/** Layout del panel interno: barra lateral + barra superior + contenido. */
$flash = tomarFlash();
$menu = [
    'dashboard' => ['Dashboard', 'dashboard', 'M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10'],
    'productos' => ['Productos', 'productos', 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
    'pedidos'   => ['Pedidos', 'pedidos', 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2M9 5h6'],
    'clientes'  => ['Clientes', 'clientes', 'M17 20h5v-2a4 4 0 00-5-3.9M9 20H4v-2a4 4 0 015-3.9m6-6.1a3 3 0 11-6 0 3 3 0 016 0z'],
];
?><!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($titulo ?? ucfirst($activo ?? 'Panel')) ?> | YoaPoint</title>
  <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body class="min-h-screen bg-slate-100 font-sans text-slate-700 antialiased">
<div class="flex min-h-screen flex-col md:flex-row">

  <!-- Barra lateral -->
  <aside class="bg-brand-900 text-blue-100 md:w-60 md:shrink-0">
    <div class="flex items-center justify-between px-5 py-4 md:block">
      <a href="<?= url('dashboard') ?>" class="text-2xl font-extrabold tracking-tight text-white">Yoa<span class="text-accent">Point</span></a>
      <p class="hidden text-xs text-blue-300 md:mt-1 md:block">Panel administrativo</p>
    </div>
    <nav class="flex gap-1 overflow-x-auto px-3 pb-3 md:flex-col md:pb-0" aria-label="Menú principal">
      <?php foreach ($menu as $clave => [$texto, $ruta, $icono]): ?>
        <a href="<?= url($ruta) ?>"
           class="flex items-center gap-3 whitespace-nowrap rounded-lg px-3 py-2 text-sm font-medium transition <?= ($activo ?? '') === $clave ? 'bg-brand-600 text-white' : 'hover:bg-white/10' ?>">
          <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="<?= $icono ?>"/></svg>
          <?= $texto ?>
        </a>
      <?php endforeach; ?>
    </nav>
  </aside>

  <div class="flex min-w-0 flex-1 flex-col">
    <!-- Barra superior -->
    <header class="flex items-center justify-between border-b border-slate-200 bg-white px-6 py-3">
      <h1 class="text-lg font-bold text-brand-900"><?= e($titulo ?? ucfirst($activo ?? '')) ?></h1>
      <div class="flex items-center gap-4">
        <div class="hidden text-right text-sm sm:block">
          <p class="font-semibold leading-tight text-slate-800"><?= e($usuario['nombre'] ?? '') ?></p>
          <p class="text-xs text-slate-500"><?= e($usuario['rol'] ?? '') ?></p>
        </div>
        <form method="post" action="<?= url('logout') ?>">
          <?= campoCsrf() ?>
          <button type="submit" class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-medium transition hover:bg-slate-50">Cerrar sesión</button>
        </form>
      </div>
    </header>

    <main class="flex-1 p-6">
      <?php if ($flash): ?>
        <div role="alert" class="mb-5 rounded-lg border px-4 py-3 text-sm <?= $flash['tipo'] === 'ok' ? 'border-green-300 bg-green-50 text-green-800' : 'border-red-300 bg-red-50 text-red-800' ?>">
          <?= e($flash['mensaje']) ?>
        </div>
      <?php endif; ?>

      <?= $contenido ?>
    </main>

    <footer class="border-t border-slate-200 bg-white px-6 py-3 text-xs text-slate-500">
      &copy; 2026 YoaPoint · Programación Web Básica – ISIL · Aguirre Adrianzen Franz Yoans
    </footer>
  </div>
</div>
</body>
</html>
