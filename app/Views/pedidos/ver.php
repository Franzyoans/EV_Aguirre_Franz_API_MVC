<a href="<?= url('pedidos') ?>" class="text-sm font-semibold text-brand-600 hover:underline">&larr; Volver a pedidos</a>
<section class="mt-3 rounded-2xl bg-white p-6 shadow-sm">
  <div class="flex flex-wrap justify-between gap-4">
    <div><h2 class="text-lg font-bold text-brand-900">Pedido #<?= (int) $pedido['id_pedido'] ?></h2><p class="text-sm text-slate-500"><?= e($pedido['fecha']) ?> · <?= e($pedido['estado']) ?></p></div>
    <div class="text-right text-sm"><p>Cliente: <b><?= e($pedido['cliente']) ?></b></p><p>Vendedor: <b><?= e($pedido['vendedor']) ?></b></p></div>
  </div>
  <div class="mt-4 overflow-x-auto">
    <table class="w-full text-left text-sm">
      <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-3 py-2">Código</th><th>Producto</th><th class="text-center">Cant.</th><th class="text-right">P. unit.</th><th class="px-3 text-right">Subtotal</th></tr></thead>
      <tbody class="divide-y divide-slate-100">
        <?php foreach ($detalle as $d): ?>
          <tr><td class="px-3 py-2 font-mono text-xs"><?= e($d['codigo']) ?></td><td><?= e($d['producto']) ?></td><td class="text-center"><?= (int) $d['cantidad'] ?></td><td class="text-right"><?= soles($d['precio_unitario']) ?></td><td class="px-3 text-right font-semibold"><?= soles($d['subtotal']) ?></td></tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot><tr><td colspan="4" class="px-3 py-3 text-right font-bold">Total</td><td class="px-3 text-right text-base font-extrabold text-brand-700"><?= soles($pedido['total']) ?></td></tr></tfoot>
    </table>
  </div>
</section>
