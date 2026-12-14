<?php $flash = tomarFlash(); ?><!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar sesión | YoaPoint</title>
  <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body class="flex min-h-screen items-center justify-center bg-gradient-to-br from-brand-900 via-brand-700 to-brand-500 px-4 font-sans antialiased">
  <main class="w-full max-w-md rounded-2xl bg-white p-8 shadow-2xl">
    <div class="text-center">
      <p class="text-3xl font-extrabold tracking-tight text-brand-700">Yoa<span class="text-accent">Point</span></p>
      <h1 class="mt-2 text-lg font-semibold text-slate-800">Iniciar sesión</h1>
      <p class="text-sm text-slate-500">Acceso al panel administrativo</p>
    </div>

    <?php if ($flash): ?>
      <div role="alert" class="mt-5 rounded-lg border px-4 py-3 text-sm <?= $flash['tipo'] === 'ok' ? 'border-green-300 bg-green-50 text-green-800' : 'border-red-300 bg-red-50 text-red-800' ?>">
        <?= e($flash['mensaje']) ?>
      </div>
    <?php endif; ?>

    <form method="post" action="<?= url('login') ?>" class="mt-6 space-y-4">
      <?= campoCsrf() ?>
      <div>
        <label for="correo" class="mb-1 block text-sm font-medium text-slate-700">Correo electrónico</label>
        <input id="correo" name="correo" type="email" required autofocus value="<?= viejo('correo') ?>"
               class="w-full rounded-lg border border-slate-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500">
      </div>
      <div>
        <label for="clave" class="mb-1 block text-sm font-medium text-slate-700">Contraseña</label>
        <input id="clave" name="clave" type="password" required
               class="w-full rounded-lg border border-slate-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500">
      </div>
      <button type="submit" class="w-full rounded-lg bg-brand-600 py-2.5 font-semibold text-white transition hover:bg-brand-700">Ingresar</button>
    </form>
  </main>
</body>
</html>
