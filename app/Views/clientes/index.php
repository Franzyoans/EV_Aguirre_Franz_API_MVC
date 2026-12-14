<form method="get" action="<?= url('clientes') ?>" class="flex gap-2">
  <label for="q" class="sr-only">Buscar</label>
  <input id="q" name="q" type="search" value="<?= e($q) ?>" placeholder="Buscar por nombre, documento o correo..." class="w-72 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
  <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Buscar</button>
</form>
<div class="mt-5 overflow-x-auto rounded-2xl bg-white shadow-sm">
  <table class="w-full text-left text-sm">
    <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-4 py-3">Cliente</th><th>Tipo</th><th>Documento</th><th>Correo</th><th>Teléfono</th></tr></thead>
    <tbody class="divide-y divide-slate-100">
      <?php if (!$clientes): ?><tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">No se encontraron clientes.</td></tr><?php endif; ?>
      <?php foreach ($clientes as $c): ?>
        <tr class="hover:bg-blue-50/40"><td class="px-4 py-3 font-medium text-slate-800"><?= e($c['nombre']) ?></td>
          <td><span class="rounded-full px-2.5 py-1 text-xs font-semibold <?= $c['tipo_cliente'] === 'EMPRESA' ? 'bg-violet-100 text-violet-700' : 'bg-sky-100 text-sky-700' ?>"><?= e($c['tipo_cliente']) ?></span></td>
          <td><?= e($c['documento']) ?></td><td><?= e($c['correo']) ?></td><td><?= e($c['telefono']) ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
