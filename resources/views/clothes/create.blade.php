<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Clothes</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>
    <h1>Create New Clothes</h1>
    @if($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('clothes.store') }}" method="POST">
        @csrf
        <div>
            <label for="name">Name:</label>
            <input type="text" name="name" id="name" required>
        </div>

        <div>
            <label for="description">Description:</label>
            <textarea name="description" id="description"></textarea>
        </div>
        <!-- Image URL -->
        <div>
            <label class="block text-sm font-medium text-gray-700">Image URL</label>
            <input type="url" name="image"
                class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
                placeholder="Enter image URL">
        </div>


        <div>
            <label for="price">Price:</label>
            <input type="number" name="price" id="price" step="0.01" required>
        </div>

        <button type="submit">Create</button>
    </form>

    <a href="{{ route('clothes.index') }}">Back to List</a>
</body>

</html>
