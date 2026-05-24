@props(['type' => 'success'])

@php
    $styles = [
        'success' => 'bg-green-50 text-green-800 border-green-400 dark:bg-green-900 dark:text-green-200 dark:border-green-600',
        'error' => 'bg-red-50 text-red-800 border-red-400 dark:bg-red-900 dark:text-red-200 dark:border-red-600',
        'warning' => 'bg-yellow-50 text-yellow-800 border-yellow-400 dark:bg-yellow-900 dark:text-yellow-200 dark:border-yellow-600',
        'info' => 'bg-blue-50 text-blue-800 border-blue-400 dark:bg-blue-900 dark:text-blue-200 dark:border-blue-600',
    ];
    $style = $styles[$type] ?? $styles['success'];
@endphp

@if (session($type) || session('status'))
    <div class="border-l-4 p-4 {{ $style }} rounded-md mb-6" role="alert">
        <p>{{ session($type) ?? session('status') }}</p>
    </div>
@endif

@if ($errors->any() && $type === 'error')
    <div class="border-l-4 p-4 {{ $style }} rounded-md mb-6" role="alert">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
