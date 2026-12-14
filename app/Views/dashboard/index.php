<?php
$tarjetas = [
    ['Productos activos', $indicadores['productos'], 'bg-blue-100 text-blue-700', null],
    ['Clientes', $indicadores['clientes'], 'bg-emerald-100 text-emerald-700', null],
    ['Pedidos (no anulados)', $indicadores['pedidos'], 'bg-violet-100 text-violet-700', null],
    ['Ventas acumuladas', soles($indicadores['ventas']), 'bg-amber-100 text-amber-700', null],
];
$maxVenta = max(array_map(fn($f) => (float) $f['monto_vendido'], $ventasCat) ?: [1]) ?: 1;
$colores = ['PAGADO' => 'bg-green-100 text-green-700', 'ENVIADO' => 'bg-blue-100 text-blue-700', 'PENDIENTE' => 'bg-amber-100 text-amber-700', 'ANULADO' => 'bg-red-100 text-red-700'];
?>
<!-- Indicadores -->
<section aria-label="Indicadores" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
  <?php foreach ($tarjetas as [$etiqueta, $valor, $color]): ?>
    <article class="rounded-2xl bg-white p-5 shadow-sm">
      <span class="inline-block rounded-lg px-2.5 py-1 text-xs font-semibold <?= $color ?>"><?= e($etiqueta) ?></span>
      <p class="mt-3 text-3xl font-extrabold text-slate-800"><?= e($valor) ?></p>
    </article>
  <?php endforeach; ?>
</section>

<div class="mt-6 grid gap-6 lg:grid-cols-2">
  <!-- Ventas por categoría -->
  <section class="rounded-2xl bg-white p-5 shadow-sm">
    <h2 class="font-bold text-brand-900">Ventas por categoría</h2>
    <p class="text-xs text-slate-500">Monto vendido sin contar pedidos anulados</p>
    <ul class="mt-4 space-y-3">
      <?php foreach ($ventasCat as $f): $pct = round(((float) $f['monto_vendido'] / $maxVenta) * 100); ?>
        <li>
          <div class="flex justify-between text-sm"><span><?= e($f['categoria']) ?></span><span class="font-semibold"><?= soles($f['monto_vendido']) ?></span></div>
          <div class="mt-1 h-2.5 rounded-full bg-slate-100"><div class="h-2.5 rounded-full bg-brand-500" style="width: <?= $pct ?>%"></div></div>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>

  <!-- Stock bajo -->
  <section class="rounded-2xl bg-white p-5 shadow-sm">
    <div class="flex items-start justify-between">
      <div><h2 class="font-bold text-brand-900">Stock bajo</h2><p class="text-xs text-slate-500">Productos con 10 unidades o menos</p></div>
      <span class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-bold text-red-700"><?= (int) $indicadores['stock_bajo'] ?></span>
    </div>
    <?php if (!$stockBajo): ?>
      <p class="mt-4 text-sm text-slate-500">No hay productos con stock bajo.</p>
    <?php else: ?>
      <table class="mt-3 w-full text-sm">
        <tbody class="divide-y divide-slate-100">
          <?php foreach ($stockBajo as $p): ?>
            <tr>
              <td class="py-2 pr-2"><p class="font-medium text-slate-800"><?= e($p['nombre']) ?></p><p class="text-xs text-slate-500"><?= e($p['codigo']) ?> · <?= e($p['categoria']) ?></p></td>
              <td class="py-2 text-right"><span class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-bold text-red-700"><?= (int) $p['stock'] ?> uds.</span></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </section>
</div>

<!-- Últimos pedidos -->
<section class="mt-6 rounded-2xl bg-white p-5 shadow-sm">
  <div class="flex items-center justify-between">
    <h2 class="font-bold text-brand-900">Últimos pedidos</h2>
    <a href="<?= url('pedidos') ?>" class="text-sm font-semibold text-brand-600 hover:underline">Ver todos</a>
  </div>
  <div class="mt-3 overflow-x-auto">
    <table class="w-full text-left text-sm">
      <thead class="text-xs uppercase text-slate-500"><tr><th class="py-2">N.º</th><th>Fecha</th><th>Cliente</th><th>Vendedor</th><th>Estado</th><th class="text-right">Total</th></tr></thead>
      <tbody class="divide-y divide-slate-100">
        <?php foreach ($ultimosPedidos as $p): ?>
          <tr>
            <td class="py-2 font-semibold"><a class="text-brand-600 hover:underline" href="<?= url('pedidos/' . (int) $p['id_pedido']) ?>">#<?= (int) $p['id_pedido'] ?></a></td>
            <td><?= e(substr($p['fecha'], 0, 10)) ?></td>
            <td><?= e($p['cliente']) ?></td>
            <td><?= e($p['vendedor']) ?></td>
            <td><span class="rounded-full px-2.5 py-1 text-xs font-semibold <?= $colores[$p['estado']] ?>"><?= e($p['estado']) ?></span></td>
            <td class="text-right font-semibold"><?= soles($p['total']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
