<?php
namespace App\Models;

class Producto {
    private $id;
    private $nombre;
    private $precio;
    private $cantidad;
    private $descripcion;
    private $imagen;
    private $estado;

    public function __construct($nombre, $precio, $cantidad, $descripcion, $imagen, $estado = 1, $id = 0) {
        $this->nombre = $nombre;
        $this->precio = $precio;
        $this->cantidad = $cantidad;
        $this->descripcion = $descripcion;
        $this->imagen = $imagen;
        $this->estado = $estado;
        $this->id = $id;
    }

    // Getters y Setters para todos los campos

    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }

    public function getNombre() { return $this->nombre; }
    public function setNombre($nombre) { $this->nombre = $nombre; }

    public function getPrecio() { return $this->precio; }
    public function setPrecio($precio) { $this->precio = $precio; }

    public function getCantidad() { return $this->cantidad; }
    public function setCantidad($cantidad) { $this->cantidad = $cantidad; }

    public function getDescripcion() { return $this->descripcion; }
    public function setDescripcion($descripcion) { $this->descripcion = $descripcion; }

    public function getImagen() { return $this->imagen; }
    public function setImagen($imagen) { $this->imagen = $imagen; }

    public function getEstado() { return $this->estado; }
    public function setEstado($estado) { $this->estado = $estado; }
}
