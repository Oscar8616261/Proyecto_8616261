<form method="post" action="save" enctype="multipart/form-data">
  <div class="mb-3">
    <label class="form-label">Nombre</label>
    <input type="text" class="form-control" name="nombre"
      value="<?= isset($producto) ? $producto->getNombre() : '' ?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Precio</label>
    <input type="number" class="form-control" name="precio" step="0.01"
      value="<?= isset($producto) ? $producto->getPrecio() : '' ?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Cantidad</label>
    <input type="number" class="form-control" name="cantidad"
      value="<?= isset($producto) ? $producto->getCantidad() : '' ?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Descripción</label>
    <textarea class="form-control" name="descripcion" required><?= isset($producto) ? $producto->getDescripcion() : '' ?></textarea>
  </div>
  <div class="mb-3">
    <label class="form-label">Imagen (archivo)</label>
    <input type="file" class="form-control" name="imagen">
    <?php if (isset($producto) && $producto->getImagen()): ?>
      <div class="mt-2">
        <strong>Imagen actual:</strong><br>
        <img src="/public/uploads/<?= $producto->getImagen() ?>" width="100">
      </div>
    <?php endif; ?>
  </div>

  <?php if (isset($producto)) echo "<input type='hidden' name='id' value='" . $producto->getId() . "'>"; ?>
  <button type="submit" class="btn btn-success">Guardar</button>
</form>
