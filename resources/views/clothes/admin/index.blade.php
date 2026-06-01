<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clothes Index</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>

    @if (session('success'))
        <div style="color: green;">
            {{ session('success') }}
        </div>
    @endif
    <h1>Clothes</h1>
    <a href="{{ route('clothes.create') }}">Create New Clothes</a>

    <div class="grid grid-cols-4 gap-4 max-w-7xl mx-auto mt-10">

        @foreach ($clothes as $clothe)
            <div
                class="mt-11 transform overflow-hidden rounded-lg bg-white shadow-md duration-300 hover:scale-105 hover:shadow-lg">
                <a href="{{ route('clothes.show', $clothe->id) }}">

                    @if ($clothe->image)
                        <img class="h-48 w-full object-cover object-center" src="{{ $clothe->image }}"
                            alt="{{ $clothe->name }}" />
                    @else
                        <img class="h-48 w-full object-cover object-center" src="https://placehold.co/600x400"
                            alt="product name" />
                    @endif
                </a>
                <div class="h-48 w-full flex items-center justify-center bg-gray-200">
                    <div class="">
                        <h2 class="mb-2 text-lg font-medium  text-gray-900">{{ $clothe->name }}</h2>
                        <p class="mb-2 text-base  text-gray-700">{{ $clothe->description }}</p>
                        <div class="flex items-center">
                            <p class="mr-2 text-lg font-semibold text-gray-900 ">
                                ${{ number_format($clothe->price, 2) }}</p>
                            <p class="text-base  font-medium text-gray-500 line-through ">$25.00</p>
                            <p class="ml-auto text-base font-medium text-green-500">20% off</p>
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-end p-4 space-x-2">
                    <a href="{{ route('clothes.edit', $clothe->id) }}"
                        class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600">Edit</a>
                    <form action="{{ route('clothes.destroy', $clothe->id) }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to delete this item?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</body>

</html>
