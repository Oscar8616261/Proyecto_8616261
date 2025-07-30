<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model {
    protected $fillable = ['nombre','precio','cantidad','descripcion','imagen','estado'];

    public function detalleVentas() {
        return $this->hasMany(DetalleVenta::class, 'producto_id');
    }
}
