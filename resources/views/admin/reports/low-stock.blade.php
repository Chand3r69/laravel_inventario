<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Productos con Stock Bajo</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; }
        h1 { text-align: center; color: #1f2937; font-size: 18px; margin-bottom: 5px; }
        p.date { text-align: center; color: #6b7280; font-size: 11px; margin-top: 0; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th { background-color: #dc2626; color: white; padding: 8px 6px; text-align: left; font-size: 10px; text-transform: uppercase; }
        td { padding: 6px; border-bottom: 1px solid #e5e7eb; font-size: 11px; }
        tr:nth-child(even) { background-color: #fef2f2; }
        .footer { text-align: center; color: #9ca3af; font-size: 10px; margin-top: 20px; }
        .highlight { font-weight: bold; color: #dc2626; }
    </style>
</head>
<body>
    <h1>Productos con Stock Bajo</h1>
    <p class="date">Generado el {{ now()->format('d/m/Y h:i A') }}</p>

    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Stock Actual</th>
                <th>Stock Mínimo</th>
                <th>Faltante</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr>
                    <td>{{ $product->code }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name }}</td>
                    <td class="highlight">{{ $product->stock }}</td>
                    <td>{{ $product->stock_min }}</td>
                    <td>{{ max(0, $product->stock_min - $product->stock) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if ($products->isEmpty())
        <p style="text-align: center; color: #6b7280; margin-top: 40px;">No hay productos con stock bajo.</p>
    @endif

    <div class="footer">
        Total de productos con stock bajo: {{ $products->count() }} — Sistema de Inventario
    </div>
</body>
</html>
