<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-6 max-w-3xl mx-auto space-y-6">
    <a href="{{ route('products.index') }}" class="text-sm text-indigo-600 hover:underline">← Back to Products</a>

    <div class="bg-white p-6 rounded-xl border space-y-4">
        @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full max-h-80 object-cover rounded-lg border">
        @endif
        <div class="text-xs uppercase font-bold text-slate-500">{{ $product->category->name ?? 'Uncategorized' }}</div>
        <h1 class="text-2xl font-extrabold">{{ $product->name }}</h1>
        <div class="text-lg font-mono font-bold">₱{{ number_format($product->price, 2) }}</div>
        <div class="text-sm text-slate-600">Stock available: {{ $product->stock }}</div>
        <p class="text-sm leading-relaxed text-slate-700">{{ $product->description }}</p>
    </div>
</body>
</html>