<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    @include('partials.navbar')

    <!-- Cart Section -->
    <div class="max-w-4xl mx-auto p-6">

        <h2 class="text-2xl font-bold mb-6">Shopping Cart</h2>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(empty($cart))
            <div class="bg-white rounded shadow p-6 text-center">
                <p class="text-gray-600 mb-4">Your cart is empty</p>
                <a href="{{ route('dashboard') }}" class="bg-blue-500 text-white px-4 py-2 rounded">Continue Shopping</a>
            </div>
        @else
            <form method="POST" action="{{ route('cart.update') }}">
                @csrf
                @method('PUT')

                <div class="bg-white rounded shadow overflow-hidden mb-6">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @php $total = 0; @endphp
                            @foreach($cart as $id => $item)
                                @php $itemTotal = $item['price'] * $item['quantity']; $total += $itemTotal; @endphp
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-12 h-12 rounded mr-3">
                                            <div>{{ $item['name'] }}</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">${{ number_format($item['price'], 2) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <input type="number" name="quantities[{{ $id }}]" value="{{ $item['quantity'] }}" min="1" class="border p-1 w-16 text-center">
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">${{ number_format($itemTotal, 2) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <form method="POST" action="{{ route('cart.remove', $id) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">Remove</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="flex justify-between items-center">
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Update Cart</button>
                    <div class="text-right">
                        <p class="text-lg font-semibold">Total: ${{ number_format($total, 2) }}</p>
                        <button type="button" class="bg-green-500 text-white px-6 py-2 rounded hover:bg-green-600 mt-2">Checkout</button>
                    </div>
                </div>
            </form>
        @endif

    </div>

</body>

</html>