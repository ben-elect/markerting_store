<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    @include('partials.navbar')

    <div class="max-w-3xl mx-auto p-6">
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('product.update', $product->id) }}" enctype="multipart/form-data" class="bg-white rounded shadow p-6">
            @csrf

            <div class="mb-4">
                <label class="block font-semibold mb-2" for="name">Name</label>
                <input id="name" name="name" type="text" value="{{ old('name', $product->name) }}" class="w-full border rounded p-2" required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2" for="description">Description</label>
                <textarea id="description" name="description" rows="5" class="w-full border rounded p-2">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block font-semibold mb-2" for="price">Price</label>
                    <input id="price" name="price" type="number" step="0.01" value="{{ old('price', $product->price) }}" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label class="block font-semibold mb-2" for="stock">Stock</label>
                    <input id="stock" name="stock" type="number" value="{{ old('stock', $product->stock) }}" class="w-full border rounded p-2" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2" for="image">Image</label>
                <input id="image" name="image" type="file" class="w-full border rounded p-2">
                @if ($product->image)
                    <div class="mt-4">
                        <p class="text-sm text-gray-600 mb-2">Current image:</p>
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="max-w-xs rounded shadow">
                    </div>
                @endif
            </div>

            <div class="flex items-center gap-4">
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Save Changes</button>
                <a href="{{ route('products.index') }}" class="text-gray-600">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>
