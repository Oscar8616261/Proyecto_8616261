<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Venta extends Model {
    protected $fillable = ['nombre_cliente','user_id','monto_total'];

    public function detalleVentas() {
        return $this->hasMany(DetalleVenta::class, 'venta_id');
    }
    public function user() {
        return $this->belongsTo(User::class);
    }
}
