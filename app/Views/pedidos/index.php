<?php $colores = ['PAGADO' => 'bg-green-100 text-green-700', 'ENVIADO' => 'bg-blue-100 text-blue-700', 'PENDIENTE' => 'bg-amber-100 text-amber-700', 'ANULADO' => 'bg-red-100 text-red-700']; ?>
<form method="get" action="<?= url('pedidos') ?>" class="flex gap-2">
  <label for="estado" class="sr-only">Estado</label>
  <select id="estado" name="estado" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
    <option value="">Todos los estados</option>
    <?php foreach (['PENDIENTE', 'PAGADO', 'ENVIADO', 'ANULADO'] as $s): ?><option <?= $estado === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?>
  </select>
  <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Filtrar</button>
</form>
<div class="mt-5 overflow-x-auto rounded-2xl bg-white shadow-sm">
  <table class="w-full text-left text-sm">
    <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-4 py-3">N.º</th><th>Fecha</th><th>Cliente</th><th>Vendedor</th><th>Estado</th><th class="text-right">Total</th><th class="px-4"></th></tr></thead>
    <tbody class="divide-y divide-slate-100">
      <?php if (!$pedidos): ?><tr><td colspan="7" class="px-4 py-10 text-center text-slate-500">No hay pedidos.</td></tr><?php endif; ?>
      <?php foreach ($pedidos as $p): ?>
        <tr class="hover:bg-blue-50/40">
          <td class="px-4 py-3 font-semibold">#<?= (int) $p['id_pedido'] ?></td>
          <td><?= e(substr($p['fecha'], 0, 16)) ?></td><td><?= e($p['cliente']) ?></td><td><?= e($p['vendedor']) ?></td>
          <td><span class="rounded-full px-2.5 py-1 text-xs font-semibold <?= $colores[$p['estado']] ?>"><?= e($p['estado']) ?></span></td>
          <td class="text-right font-semibold"><?= soles($p['total']) ?></td>
          <td class="px-4 text-right"><a href="<?= url('pedidos/' . (int) $p['id_pedido']) ?>" class="text-sm font-semibold text-brand-600 hover:underline">Ver detalle</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
