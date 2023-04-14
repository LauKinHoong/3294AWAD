<!DOCTYPE html>
<html lang="en">
@extends('layouts.app')
@section('content')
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
            
            <div class="form-group">
                <label for="category">Category</label>
                <select class="form-control @error('category') is-invalid @enderror" id="category" name="category" required>
                <?php $categories = ['keyboards-mice', 'storage-devices', 'audio-video-acc','cables','laptop-acc'] ?>
                <option value="">Select a category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}" {{ old('category') == $category ? 'selected' : '' }}>{{ $category }}</option>
                    @endforeach
                </select>
                @error('category')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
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
    @endsection
</html>