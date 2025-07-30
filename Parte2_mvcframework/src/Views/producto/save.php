<h2>Resultado de la operación</h2>
<div class="alert alert-success">
  Producto <?= strtolower($data['resultado']) ?> correctamente.
</div>

<ul class="list-group mb-3">
  <li class="list-group-item"><strong>Nombre:</strong> <?= $data['producto']->getNombre() ?></li>
  <li class="list-group-item"><strong>Precio:</strong> <?= $data['producto']->getPrecio() ?></li>
  <li class="list-group-item"><strong>Cantidad:</strong> <?= $data['producto']->getCantidad() ?></li>
  <li class="list-group-item"><strong>Descripción:</strong> <?= $data['producto']->getDescripcion() ?></li>
  <li class="list-group-item">
    <strong>Imagen:</strong><br>
    <?php if ($data['producto']->getImagen()): ?>
      <img src="/public/uploads/<?= $data['producto']->getImagen() ?>" width="100">
    <?php else: ?>
      <span>Sin imagen</span>
    <?php endif; ?>
  </li>
</ul>

<a href="/producto/" class="btn btn-primary">Volver a productos</a>
