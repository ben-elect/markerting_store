<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Food List</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="max-w-5xl mx-auto py-10">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold">Food Items</h1>
            <a href="{{ route('food.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Create Food</a>
        </div>

        @if(session('success'))
            <div class="mb-4 rounded-lg bg-green-100 border border-green-300 p-4 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if($foods->isEmpty())
            <div class="rounded-lg bg-white p-6 shadow-sm">
                No food items found.
            </div>
        @else
            <div class="grid gap-6 md:grid-cols-2">
                @foreach ($foods as $food)
                    <div class="rounded-xl border bg-white p-6 shadow-sm">
                        <div class="flex items-start gap-4">
                            <img src="{{ $food->image ?: 'https://placehold.co/300x200' }}" alt="{{ $food->name }}" class="h-32 w-32 rounded-lg object-cover">
                            <div class="flex-1">
                                <h2 class="text-xl font-semibold">{{ $food->name }}</h2>
                                <p class="mt-2 text-sm text-gray-600">{{ \Illuminate\Support\Str::limit($food->description, 120) }}</p>
                                <p class="mt-3 text-lg font-bold">${{ number_format($food->price, 2) }}</p>
                            </div>
                        </div>
                        <div class="mt-4 flex flex-wrap gap-2">
                            <a href="{{ route('food.show', $food->id) }}" class="px-3 py-2 rounded bg-slate-700 text-white hover:bg-slate-800">View</a>
                            <a href="{{ route('food.edit', $food->id) }}" class="px-3 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">Edit</a>
                            <form action="{{ route('food.destroy', $food->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete this food item?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-2 rounded bg-red-600 text-white hover:bg-red-700">Delete</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</body>
</html>