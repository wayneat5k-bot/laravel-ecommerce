<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My E-Commerce CRUD</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-6 max-w-6xl mx-auto space-y-8">
    <h1 class="text-2xl font-extrabold">My E-Commerce Product Manager</h1>

    @if(session('success'))
        <div class="p-3 rounded-lg bg-emerald-100 text-emerald-900 text-sm font-bold">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-3 rounded-lg bg-rose-100 text-rose-900 text-sm">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- CREATE: Upload Product + Image Form --}}
    <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data"
          class="bg-white p-5 rounded-xl border grid sm:grid-cols-2 gap-3">
        @csrf
        <input type="text" name="name" value="{{ old('name') }}" placeholder="Product Name" required class="border rounded-lg px-3 py-2 text-sm">
        <select name="category_id" required class="border rounded-lg px-3 py-2 text-sm">
            <option value="">-- Select Category --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <input type="number" step="0.01" name="price" value="{{ old('price') }}" placeholder="Price" required class="border rounded-lg px-3 py-2 text-sm">
        <input type="number" name="stock" value="{{ old('stock') }}" placeholder="Stock" required class="border rounded-lg px-3 py-2 text-sm">
        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/*" required class="border rounded-lg px-3 py-2 text-sm sm:col-span-2">
        <textarea name="description" placeholder="Product Description" required class="border rounded-lg px-3 py-2 text-sm sm:col-span-2">{{ old('description') }}</textarea>
        <button class="bg-rose-600 hover:bg-rose-500 text-white py-2 rounded-lg font-bold text-sm sm:col-span-2">
            + Upload Product
        </button>
    </form>

    {{-- SEARCH & CATEGORY FILTER --}}
    <form method="GET" action="{{ route('products.index') }}" class="bg-white p-4 rounded-xl border flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search product name..."
               class="border rounded-lg px-3 py-2 text-sm flex-1 min-w-[200px]">
        <select name="category_id" class="border rounded-lg px-3 py-2 text-sm">
            <option value="">All Categories</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <button class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm font-bold">Filter</button>
        <a href="{{ route('products.index') }}" class="px-4 py-2 rounded-lg border text-sm">Reset</a>
    </form>

    {{-- READ / UPDATE / DELETE: Products Table --}}
    <div class="bg-white rounded-xl border overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-100 font-bold uppercase text-slate-600">
                <tr>
                    <th class="p-3">Image</th>
                    <th class="p-3">Product Name</th>
                    <th class="p-3">Category</th>
                    <th class="p-3">Price</th>
                    <th class="p-3">Stock</th>
                    <th class="p-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($products as $product)
                    <tr>
                        <td class="p-3">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                     class="w-14 h-14 object-cover rounded-lg border">
                            @endif
                        </td>
                        <td class="p-3 font-bold">
                            <a href="{{ route('products.show', $product) }}" class="hover:underline text-slate-900">
                                {{ $product->name }}
                            </a>
                        </td>
                        <td class="p-3">{{ $product->category->name ?? 'N/A' }}</td>
                        <td class="p-3 font-mono">₱{{ number_format($product->price, 2) }}</td>
                        <td class="p-3">{{ $product->stock }}</td>
                        <td class="p-3 text-right space-x-2">
                            <a href="{{ route('products.show', $product) }}" class="text-slate-600 font-bold hover:underline">View</a>
                            <a href="{{ route('products.edit', $product) }}" class="text-indigo-600 font-bold hover:underline">Edit</a>
                            <form method="POST" action="{{ route('products.destroy', $product) }}" class="inline">
                                @csrf @method('DELETE')
                                <button class="text-rose-600 font-bold hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-6 text-center text-slate-400">No products found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $products->links() }}</div>
</body>
</html>