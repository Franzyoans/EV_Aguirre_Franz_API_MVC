<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($titulo ?? 'Error') ?> | YoaPoint</title>
  <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-100 px-4 font-sans">
  <div class="max-w-md rounded-2xl bg-white p-8 text-center shadow">
    <p class="text-5xl font-extrabold text-brand-600">:(</p>
    <h1 class="mt-3 text-xl font-bold text-slate-800"><?= e($titulo ?? 'Página no encontrada') ?></h1>
    <a href="<?= url('/') ?>" class="mt-5 inline-block rounded-lg bg-brand-600 px-5 py-2 text-sm font-semibold text-white hover:bg-brand-700">Volver al inicio</a>
  </div>
</body>
</html>
