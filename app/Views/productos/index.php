<div class="flex flex-wrap items-center justify-between gap-3">
  <form method="get" action="<?= url('productos') ?>" class="flex flex-wrap gap-2">
    <label for="q" class="sr-only">Buscar</label>
    <input id="q" name="q" type="search" value="<?= e($filtros['q']) ?>" placeholder="Buscar por código o nombre..."
           class="w-64 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
    <label for="cat" class="sr-only">Categoría</label>
    <select id="cat" name="id_categoria" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
      <option value="">Todas las categorías</option>
      <?php foreach ($categorias as $c): ?>
        <option value="<?= (int) $c['id_categoria'] ?>" <?= (string) $filtros['id_categoria'] === (string) $c['id_categoria'] ? 'selected' : '' ?>><?= e($c['nombre']) ?></option>
      <?php endforeach; ?>
    </select>
    <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Filtrar</button>
  </form>
  <a href="<?= url('productos/crear') ?>" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white shadow transition hover:bg-brand-700">+ Nuevo producto</a>
</div>

<div class="mt-5 overflow-x-auto rounded-2xl bg-white shadow-sm">
  <table class="w-full text-left text-sm">
    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
      <tr><th class="px-4 py-3">Código</th><th>Producto</th><th>Categoría</th><th class="text-right">Precio</th><th class="text-center">Stock</th><th class="text-center">Estado</th><th class="px-4 text-right">Acciones</th></tr>
    </thead>
    <tbody class="divide-y divide-slate-100">
      <?php if (!$productos): ?>
        <tr><td colspan="7" class="px-4 py-10 text-center text-slate-500">No se encontraron productos.</td></tr>
      <?php endif; ?>
      <?php foreach ($productos as $p): ?>
        <tr class="hover:bg-blue-50/40">
          <td class="px-4 py-3 font-mono text-xs text-slate-500"><?= e($p['codigo']) ?></td>
          <td class="font-medium text-slate-800"><?= e($p['nombre']) ?></td>
          <td><?= e($p['categoria']) ?></td>
          <td class="text-right font-semibold text-brand-700"><?= soles($p['precio_venta']) ?></td>
          <td class="text-center"><span class="rounded-full px-2.5 py-1 text-xs font-bold <?= $p['stock'] > 10 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>"><?= (int) $p['stock'] ?></span></td>
          <td class="text-center"><span class="rounded-full px-2.5 py-1 text-xs font-semibold <?= $p['estado'] ? 'bg-green-100 text-green-700' : 'bg-slate-200 text-slate-600' ?>"><?= $p['estado'] ? 'Activo' : 'Inactivo' ?></span></td>
          <td class="px-4 text-right">
            <div class="flex justify-end gap-2">
              <a href="<?= url('productos/' . (int) $p['id_producto'] . '/editar') ?>" class="rounded-lg border border-slate-300 px-3 py-1 text-xs font-semibold hover:bg-slate-50">Editar</a>
              <form method="post" action="<?= url('productos/' . (int) $p['id_producto'] . '/eliminar') ?>" onsubmit="return confirm('¿Eliminar el producto «<?= e(addslashes($p['nombre'])) ?>»?');">
                <?= campoCsrf() ?>
                <button class="rounded-lg border border-red-300 px-3 py-1 text-xs font-semibold text-red-600 hover:bg-red-50">Eliminar</button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<p class="mt-3 text-xs text-slate-500"><?= count($productos) ?> producto(s) mostrado(s)</p>
