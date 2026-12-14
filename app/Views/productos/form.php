<?php
$editando = $producto !== null;
$valor = fn(string $c) => $editando && !isset($_SESSION['viejo']) ? e($producto[$c] ?? '') : viejo($c, $editando ? '' : ($c === 'stock' ? '0' : ($c === 'estado' ? '1' : '')));
$err = fn(string $c) => isset($errores[$c]) ? '<p class="mt-1 text-xs text-red-600">' . e($errores[$c]) . '</p>' : '';
$borde = fn(string $c) => isset($errores[$c]) ? 'border-red-400' : 'border-slate-300';
$accion = $editando ? url('productos/' . (int) $producto['id_producto']) : url('productos');
$sel = fn(string $c, $v) => (string) $valor($c) === (string) $v ? 'selected' : '';
?>
<div class="mx-auto max-w-3xl">
  <a href="<?= url('productos') ?>" class="text-sm font-semibold text-brand-600 hover:underline">&larr; Volver a productos</a>
  <form method="post" action="<?= $accion ?>" class="mt-3 space-y-5 rounded-2xl bg-white p-6 shadow-sm" novalidate>
    <?= campoCsrf() ?>
    <h2 class="text-lg font-bold text-brand-900"><?= $editando ? 'Editar producto' : 'Nuevo producto' ?></h2>

    <?php if ($errores): ?>
      <div role="alert" class="rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-800">Revise los campos marcados en rojo.</div>
    <?php endif; ?>

    <div class="grid gap-4 sm:grid-cols-3">
      <div>
        <label for="codigo" class="mb-1 block text-sm font-medium">Código *</label>
        <input id="codigo" name="codigo" value="<?= $valor('codigo') ?>" maxlength="20" class="w-full rounded-lg border <?= $borde('codigo') ?> px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500"><?= $err('codigo') ?>
      </div>
      <div class="sm:col-span-2">
        <label for="nombre" class="mb-1 block text-sm font-medium">Nombre *</label>
        <input id="nombre" name="nombre" value="<?= $valor('nombre') ?>" maxlength="120" class="w-full rounded-lg border <?= $borde('nombre') ?> px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500"><?= $err('nombre') ?>
      </div>
    </div>

    <div>
      <label for="descripcion" class="mb-1 block text-sm font-medium">Descripción</label>
      <textarea id="descripcion" name="descripcion" rows="2" maxlength="255" class="w-full rounded-lg border <?= $borde('descripcion') ?> px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500"><?= $valor('descripcion') ?></textarea><?= $err('descripcion') ?>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
      <div>
        <label for="precio_venta" class="mb-1 block text-sm font-medium">Precio de venta (S/) *</label>
        <input id="precio_venta" name="precio_venta" inputmode="decimal" value="<?= $valor('precio_venta') ?>" class="w-full rounded-lg border <?= $borde('precio_venta') ?> px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500"><?= $err('precio_venta') ?>
      </div>
      <div>
        <label for="stock" class="mb-1 block text-sm font-medium">Stock *</label>
        <input id="stock" name="stock" inputmode="numeric" value="<?= $valor('stock') ?>" class="w-full rounded-lg border <?= $borde('stock') ?> px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500"><?= $err('stock') ?>
      </div>
      <div>
        <label for="estado" class="mb-1 block text-sm font-medium">Estado *</label>
        <select id="estado" name="estado" class="w-full rounded-lg border <?= $borde('estado') ?> px-3 py-2">
          <option value="1" <?= $sel('estado', 1) ?>>Activo</option>
          <option value="0" <?= $sel('estado', 0) ?>>Inactivo</option>
        </select><?= $err('estado') ?>
      </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
      <div>
        <label for="id_categoria" class="mb-1 block text-sm font-medium">Categoría *</label>
        <select id="id_categoria" name="id_categoria" class="w-full rounded-lg border <?= $borde('id_categoria') ?> px-3 py-2">
          <option value="">Seleccione...</option>
          <?php foreach ($categorias as $c): ?><option value="<?= (int) $c['id_categoria'] ?>" <?= $sel('id_categoria', $c['id_categoria']) ?>><?= e($c['nombre']) ?></option><?php endforeach; ?>
        </select><?= $err('id_categoria') ?>
      </div>
      <div>
        <label for="id_proveedor" class="mb-1 block text-sm font-medium">Proveedor *</label>
        <select id="id_proveedor" name="id_proveedor" class="w-full rounded-lg border <?= $borde('id_proveedor') ?> px-3 py-2">
          <option value="">Seleccione...</option>
          <?php foreach ($proveedores as $p): ?><option value="<?= (int) $p['id_proveedor'] ?>" <?= $sel('id_proveedor', $p['id_proveedor']) ?>><?= e($p['razon_social']) ?></option><?php endforeach; ?>
        </select><?= $err('id_proveedor') ?>
      </div>
    </div>

    <div class="flex justify-end gap-3 border-t border-slate-100 pt-4">
      <a href="<?= url('productos') ?>" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold hover:bg-slate-50">Cancelar</a>
      <button type="submit" class="rounded-lg bg-brand-600 px-5 py-2 text-sm font-semibold text-white hover:bg-brand-700"><?= $editando ? 'Guardar cambios' : 'Registrar producto' ?></button>
    </div>
  </form>
</div>
