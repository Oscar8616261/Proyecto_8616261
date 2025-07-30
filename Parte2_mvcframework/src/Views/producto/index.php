<h2>Lista de productos</h2>
<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>ID</th>
      <th>Nombre</th>
      <th>Precio</th>
      <th>Cantidad</th>
      <th>Descripción</th>
      <th>Imagen</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($productos as $p): ?>
      <tr>
        <td><?= $p->getId() ?></td>
        <td><?= $p->getNombre() ?></td>
        <td><?= $p->getPrecio() ?></td>
        <td><?= $p->getCantidad() ?></td>
        <td><?= $p->getDescripcion() ?></td>
        <td>
          <?php if ($p->getImagen()) : ?>
            <img src="/public/uploads/<?= $p->getImagen() ?>" width="60">
          <?php endif; ?>
        </td>
        <td>
          <form action="edit" method="post" style="display:inline;">
            <input type="hidden" name="id" value="<?= $p->getId() ?>">
            <button class="btn btn-warning btn-sm">Editar</button>
          </form>
          <form action="baja" method="post" style="display:inline;">
            <input type="hidden" name="id" value="<?= $p->getId() ?>">
            <button class="btn btn-danger btn-sm">Dar de baja</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
