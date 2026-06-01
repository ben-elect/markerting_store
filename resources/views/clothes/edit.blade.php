<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Clothes</title>
</head>
<body>
    <h1>Edit Clothes</h1>

    @if($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form action="{{ route('clothes.update', $clothe->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label for="name">Name:</label>
            <input type="text" name="name" id="name" value="{{ $clothe->name ?? '' }}" required>
        </div>
        
        <div>
            <label for="description">Description:</label>
            <textarea name="description" id="description">{{ $clothe->description ?? '' }}</textarea>
        </div>
        <div>
            <label for="image">Image URL:</label>
            <input type="url" name="image" id="image" value="{{ $clothe->image ?? '' }}">
        </div>
        
        <div>
            <label for="price">Price:</label>
            <input type="number" name="price" id="price" step="0.01" value="{{ $clothe->price ?? '' }}" required>
        </div>
        
        <button type="submit">Update</button>
    </form>
    
    <a href="{{ route('clothes.index') }}">Back to List</a>
</body>
</html>