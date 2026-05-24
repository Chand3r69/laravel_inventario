@props(['stock' => 0, 'stockMin' => 1])

@php
    $isOutOfStock = $stock === 0;
    $isLowStock = $stock <= $stockMin;
@endphp

@if ($isOutOfStock)
    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
        Agotado
    </span>
@elseif ($isLowStock)
    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
        Stock Bajo ({{ $stock }})
    </span>
@else
    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
        Disponible ({{ $stock }})
    </span>
@endif
