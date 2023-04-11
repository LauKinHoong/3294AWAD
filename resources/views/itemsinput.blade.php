<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Add New Item</title>
    </head>
    <body>
        <form action="{{ url('/items') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div>
                <label for="name">Name:</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
            </div>
            <div>
                <label for="category">Category:</label>
                <input type="text" name="category" value="{{ old('category') }}" required>
            </div>
            <div>
                <label for="description">Description:</label>
                <textarea name="description" required>{{ old('description') }}</textarea>
            </div>
            <div>
                <label for="price">Price:</label>
                <input type="number" name="price" step="0.01" min="0" value="{{ old('price') }}" required>
            </div>
            <div>
                <label for="image">Image:</label>
                <input type="file" name="image">
            </div>
            <button type="submit">Add Item</button>
        </form>

    </body>

</html>