<?php

namespace App\Livewire;
use Livewire\Component;
use App\Models\Producto;
use App\Models\Venta;
use App\Models\DetalleVenta;
use Illuminate\Support\Facades\Auth;

class Carrito extends Component
{
    public $carrito = [], $nombre_cliente;

    public function agregarProducto($id) {
        $prod = Producto::find($id);
        if (!$prod || $prod->estado===0) return;
        $item = $this->carrito[$id] ?? null;
        if ($item) {
            if ($item['cantidad'] < $prod->cantidad) $this->carrito[$id]['cantidad']++;
        } else {
            $this->carrito[$id] = [
                'id'=>$prod->id, 'nombre'=>$prod->nombre,
                'imagen'=>$prod->imagen, 'precio'=>$prod->precio,
                'cantidad'=>1
            ];
        }
    }

    public function quitarProducto($id) {
        unset($this->carrito[$id]);
    }

    public function actualizarCantidad($id, $cant) {
        if (isset($this->carrito[$id]) && $cant>0)
            $this->carrito[$id]['cantidad'] = intval($cant);
    }

    public function realizarCompra() {
        $this->validate(['nombre_cliente'=>'required|string|max:255']);
        if (empty($this->carrito)) {
            session()->flash('error','Carrito vacío');
            return;
        }
        // validar stock
        foreach ($this->carrito as $item) {
            $p = Producto::find($item['id']);
            if (!$p || $p->cantidad < $item['cantidad']) {
                session()->flash('error',"Stock insuficiente para {$p->nombre}");
                return;
            }
        }
        // crear venta
        $total = collect($this->carrito)->sum(fn($i) => $i['precio']*$i['cantidad']);
        $venta = Venta::create([
            'nombre_cliente'=>$this->nombre_cliente,
            'user_id'=>Auth::id(),
            'monto_total'=>$total
        ]);
        foreach ($this->carrito as $item) {
            $p = Producto::find($item['id']);
            $p->cantidad -= $item['cantidad'];
            $p->save();
            DetalleVenta::create([
                'venta_id'=>$venta->id,
                'producto_id'=>$p->id,
                'cantidad'=>$item['cantidad'],
                'precio_unitario'=>$p->precio,
                'subtotal'=>$p->precio * $item['cantidad']
            ]);
        }
        $this->carrito = [];
        $this->nombre_cliente = '';
        session()->flash('success','Compra realizada con éxito');
    }

    public function render()
    {
        $productos = Producto::where('estado', 1)->get();
        return view('livewire.carrito', compact('productos'))->layout('layouts.app');
    }

}
