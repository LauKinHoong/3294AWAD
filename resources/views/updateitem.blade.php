<!DOCTYPE html>
<html lang="en">
@extends('layouts.app')
@section('content')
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
                <label for="description">Description:</label>
                <textarea name="description" required>{{$data['description']}}</textarea>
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
    @endsection
</html>