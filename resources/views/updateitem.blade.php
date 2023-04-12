<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link rel="stylesheet" href="{{ asset('css/itemform.css') }}">
        <title>Update Item</title>
    </head>
    <body>
        <form action="updateitem" method="post" enctype="multipart/form-data">
            @csrf
            
            <input type="hidden" name="id" value="{{$data['id']}}"><br>
                      
            <div>
                <label for="name">Name:</label>
                <input type="text" name="name" value="{{$data['name']}}" required>
            </div>
            <div>
                <label for="category">Category:</label>
                <input type="text" name="category" value="{{$data['category']}}" required>
            </div>
            <div>
                <label for="description">Description:</label>
                <textarea name="description" required>{{$data['description']}}</textarea>
            </div>
            <div>
                <label for="price">Price:</label>
                <input type="number" name="price" step="0.01" min="0" value="{{$data['price']}}" required>
            </div>
            <div>
                <label for="image">Image:</label>
                <input type="file" name="image">
            </div>           
            
            <button type="submit"> Update Item </button>

        </form>
    </body>
</html>