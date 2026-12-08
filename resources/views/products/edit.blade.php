<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-6 max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-extrabold">Edit Product</h1>
        <a href="{{ route('products.index') }}" class="text-sm text-indigo-600 hover:underline">← Back</a>
    </div>

    <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data"
          class="bg-white p-5 rounded-xl border space-y-3">
        @csrf
        @method('PUT')

        <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full border rounded-lg px-3 py-2 text-sm">

        <select name="category_id" required class="w-full border rounded-lg px-3 py-2 text-sm">
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <div class="grid sm:grid-cols-2 gap-3">
            <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required class="border rounded-lg px-3 py-2 text-sm">
            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required class="border rounded-lg px-3 py-2 text-sm">
        </div>

        <div>
            <p class="text-xs text-slate-500 mb-1">Current Image:</p>
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-24 h-24 object-cover rounded-lg border mb-2">
            @endif
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/*" class="w-full border rounded-lg px-3 py-2 text-sm">
        </div>

        <textarea name="description" required class="w-full border rounded-lg px-3 py-2 text-sm">{{ old('description', $product->description) }}</textarea>

        <button class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-lg font-bold text-sm">
            Save Changes
        </button>
    </form>
</body>
</html>