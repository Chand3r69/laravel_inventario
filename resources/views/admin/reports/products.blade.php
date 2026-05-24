<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte de Productos</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; }
        h1 { text-align: center; color: #1f2937; font-size: 18px; margin-bottom: 5px; }
        p.date { text-align: center; color: #6b7280; font-size: 11px; margin-top: 0; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th { background-color: #1f2937; color: white; padding: 8px 6px; text-align: left; font-size: 10px; text-transform: uppercase; }
        td { padding: 6px; border-bottom: 1px solid #e5e7eb; font-size: 11px; }
        tr:nth-child(even) { background-color: #f9fafb; }
        .footer { text-align: center; color: #9ca3af; font-size: 10px; margin-top: 20px; }
        .badge { display: inline-block; padding: 1px 6px; border-radius: 3px; font-size: 10px; }
        .badge-green { background: #d1fae5; color: #065f46; }
        .badge-yellow { background: #fef3c7; color: #92400e; }
        .badge-red { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    <h1>Reporte de Inventario - Productos</h1>
    <p class="date">Generado el {{ now()->format('d/m/Y h:i A') }}</p>

    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Stock Mín</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr>
                    <td>{{ $product->code }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name }}</td>
                    <td>Bs. {{ number_format($product->price, 2) }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>{{ $product->stock_min }}</td>
                    <td>
                        @php
                            $isOut = $product->stock === 0;
                            $isLow = $product->stock <= $product->stock_min;
                            $badgeClass = $isOut ? 'badge-red' : ($isLow ? 'badge-yellow' : 'badge-green');
                            $label = $isOut ? 'Agotado' : ($isLow ? 'Stock Bajo' : 'Disponible');
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ $label }}</span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if ($products->isEmpty())
        <p style="text-align: center; color: #6b7280; margin-top: 40px;">No hay productos para mostrar.</p>
    @endif

    <div class="footer">
        Total de productos: {{ $products->count() }} — Sistema de Inventario
    </div>
</body>
</html>
