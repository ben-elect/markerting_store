<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $food->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="max-w-4xl mx-auto mt-10 bg-white p-6 rounded-xl shadow">
        <div class="flex flex-col gap-6 md:flex-row">
            <img src="{{ $food->image ?: 'https://placehold.co/600x400' }}" alt="{{ $food->name }}" class="h-80 w-full max-w-md rounded-lg object-cover">
            <div class="flex-1">
                <h1 class="text-3xl font-bold">{{ $food->name }}</h1>
                <p class="mt-3 text-gray-700">{{ $food->description }}</p>
                <p class="mt-4 text-2xl font-semibold">${{ number_format($food->price, 2) }}</p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('food.edit', $food->id) }}" class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">Edit</a>
                    <form action="{{ route('food.destroy', $food->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete this food item?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 rounded bg-red-600 text-white hover:bg-red-700">Delete</button>
                    </form>
                </div>
                <a href="{{ route('food.index') }}" class="mt-4 inline-block text-blue-600 hover:underline">Back to food list</a>
            </div>
        </div>
    </div>
</body>
</html>