<div class="container mx-auto px-6 py-10">
  <h2 class="text-3xl font-bold text-gray-800 mb-6">🛒 Carrito de Compras</h2>

  {{-- Mensajes de sesión --}}
  @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
      {{ session('success') }}
    </div>
  @endif
  @if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
      {{ session('error') }}
    </div>
  @endif

  {{-- Lista de productos --}}
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 mb-10">
    @foreach($productos as $prod)
      <div class="bg-white rounded-lg shadow hover:shadow-md transition p-4">
        @if ($prod->imagen)
          <img src="{{ asset('storage/'.$prod->imagen) }}" class="w-full h-40 object-cover rounded mb-3" alt="{{ $prod->nombre }}">
        @endif
        <h4 class="text-lg font-semibold text-gray-800">{{ $prod->nombre }}</h4>
        <p class="text-sm text-gray-600">Bs {{ number_format($prod->precio, 2, ',', '.') }} | Stock: {{ $prod->cantidad }}</p>
        <button wire:click="agregarProducto({{ $prod->id }})"
                class="mt-3 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded w-full transition">
          ➕ Agregar al carrito
        </button>
      </div>
    @endforeach
  </div>

  {{-- Carrito --}}
  <div class="bg-white p-6 rounded-lg shadow-md">
    <h3 class="text-2xl font-semibold text-gray-800 mb-5">🧺 Productos en el carrito</h3>

    @if(empty($carrito))
      <p class="text-gray-500">No hay productos agregados.</p>
    @else
      <div class="overflow-x-auto">
        <table class="min-w-full table-auto mb-6 text-sm text-left text-gray-600">
          <thead class="bg-gray-100">
            <tr>
              <th class="p-2">Imagen</th>
              <th class="p-2">Producto</th>
              <th class="p-2">Precio</th>
              <th class="p-2">Cantidad</th>
              <th class="p-2">Subtotal</th>
              <th class="p-2">Acción</th>
            </tr>
          </thead>
          <tbody>
            @foreach($carrito as $item)
              <tr class="border-b">
                <td class="p-2">
                  @if($item['imagen'])
                    <img src="{{ asset('storage/'.$item['imagen']) }}" class="w-12 h-12 object-cover rounded">
                  @endif
                </td>
                <td class="p-2 font-medium">{{ $item['nombre'] }}</td>
                <td class="p-2">Bs {{ number_format($item['precio'], 2, ',', '.') }}</td>
                <td class="p-2">
                  <input type="number"
                         min="1"
                         value="{{ $item['cantidad'] }}"
                         wire:change="actualizarCantidad({{ $item['id'] }}, $event.target.value)"
                         class="w-20 border-gray-300 rounded p-1 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </td>
                <td class="p-2 font-semibold">Bs {{ number_format($item['precio'] * $item['cantidad'], 2, ',', '.') }}</td>
                <td class="p-2">
                  <button wire:click="quitarProducto({{ $item['id'] }})"
                          class="text-red-600 hover:underline">Eliminar</button>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      {{-- Cliente y botón de compra --}}
      <div class="mb-5">
        <label class="block font-medium text-gray-700 mb-2">👤 Nombre del cliente:</label>
        <input wire:model="nombre_cliente"
               type="text"
               placeholder="Ingrese el nombre del cliente"
               class="w-full border-gray-300 rounded-lg shadow-sm p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <button wire:click="realizarCompra"
              class="bg-green-600 hover:bg-green-700 text-white text-lg font-semibold px-6 py-3 rounded-lg shadow transition">
        ✅ Finalizar Compra
      </button>
    @endif
  </div>
</div>
