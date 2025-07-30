<?php
namespace App\Controllers;

use App\Controller;
use App\Models\Producto;
use App\Util\DatabaseConn;

class ProductoController extends Controller {
    public function index() {
        $productos = [];
        $db = DatabaseConn::getConn();
        $rs = $db->query('SELECT * FROM Productos WHERE estado = 1');

        foreach ($rs as $prod) {
            $productos[] = new Producto(
                $prod->nombre,
                $prod->precio,
                $prod->cantidad,
                $prod->descripcion,
                $prod->imagen,
                $prod->estado,
                $prod->id
            );
        }

        $this->render('producto/index', ['productos' => $productos]);
    }

    public function create() {
        $this->render('producto/create');
    }

    public function save() {
        $db = DatabaseConn::getConn();

        $nombre = $_POST['nombre'];
        $precio = $_POST['precio'];
        $cantidad = $_POST['cantidad'];
        $descripcion = $_POST['descripcion'];
        $estado = 1;

        // Si estamos editando, recuperamos el producto anterior
        $productoExistente = null;
        if (isset($_POST['id'])) {
            $rs = $db->query('SELECT * FROM Productos WHERE id = ?', $_POST['id']);
            $productoExistente = $rs->fetch();
        }

        // Imagen
        $nombreImagen = $productoExistente ? $productoExistente['imagen'] : '';

        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $nombreOriginal = basename($_FILES['imagen']['name']);
            $extension = pathinfo($nombreOriginal, PATHINFO_EXTENSION);
            $nombreBase = pathinfo($nombreOriginal, PATHINFO_FILENAME);
            $nombreImagen = $nombreBase . '_' . date('Ymd_His') . '.' . $extension;
            $rutaDestino = 'public/uploads/' . $nombreImagen;
            $rutaLaravel = 'C:/Users/PERSONAL/Desktop/Proyecto_8616261/Parte1_Laravel/public/storage/' . $nombreImagen;

            move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaDestino);

            if (file_exists($rutaDestino)) {
                copy($rutaDestino, $rutaLaravel);
            }
        }

        if (isset($_POST['id'])) {
            $p = new Producto($nombre, $precio, $cantidad, $descripcion, $nombreImagen, $estado, $_POST['id']);
            $db->query('UPDATE Productos SET ? WHERE id = ?', [
                'nombre' => $p->getNombre(),
                'precio' => $p->getPrecio(),
                'cantidad' => $p->getCantidad(),
                'descripcion' => $p->getDescripcion(),
                'imagen' => $p->getImagen()
            ], $p->getId());

            $data = ['resultado' => 'ACTUALIZADO', 'producto' => $p];
        } else {
            $p = new Producto($nombre, $precio, $cantidad, $descripcion, $nombreImagen, $estado);
            $db->query('INSERT INTO Productos ?', [
                'nombre' => $p->getNombre(),
                'precio' => $p->getPrecio(),
                'cantidad' => $p->getCantidad(),
                'descripcion' => $p->getDescripcion(),
                'imagen' => $p->getImagen(),
                'estado' => $estado
            ]);

            $p->setId($db->getInsertId());
            $data = ['resultado' => 'INSERTADO', 'producto' => $p];
        }

        $this->render('producto/save', ['data' => $data]);
    }

    public function baja() {
        $id = $_POST['id'];
        $db = DatabaseConn::getConn();
        $total = $db->query('UPDATE Productos SET estado = 0 WHERE id = ?', $id)->getRowCount();

        $data = $total == 1
            ? ['resultado' => 'DADO DE BAJA']
            : ['resultado' => 'ID INCORRECTO'];

        $this->render('producto/baja', ['data' => $data]);
    }

    public function edit() {
        $id = $_POST['id'];
        $db = DatabaseConn::getConn();
        $rs = $db->query('SELECT * FROM Productos WHERE id = ?', $id);
        $prod = $rs->fetch();

        $p = new Producto(
            $prod['nombre'],
            $prod['precio'],
            $prod['cantidad'],
            $prod['descripcion'],
            $prod['imagen'],
            $prod['estado'],
            $prod['id']
        );

        $this->render('producto/create', ['producto' => $p]);
    }
}
