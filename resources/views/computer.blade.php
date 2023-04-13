@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link rel="stylesheet" href="{{ asset('css/nicestyle.css') }}">
        <title>Easy Sales Charity. Spend more. Save more.</title>
        
    </head>
    
    <body>
    <div class="relative flex items-top justify-center min-h-screen bg-gray-100 dark:bg-gray-900 sm:items-center py-4 sm:pt-0">
            @if (Route::has('login'))
                <div class="hidden fixed top-0 right-0 px-6 py-4 sm:block">
                    @auth
                        <a href="{{ url('/home') }}" class="text-sm text-gray-700 dark:text-gray-500 underline">Home</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm text-gray-700 dark:text-gray-500 underline">Log in</a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="ml-4 text-sm text-gray-700 dark:text-gray-500 underline">Register</a>
                        @endif
                    @endauth
                </div>
            @endif

      </div>
        <a id="banner" href="#"></a>
        <!-- Main body -->
        <header>
        <a id="nav-top"></a>

    <div id="nav-belt">
      <div class="nav-left">
        <div id="nav-logo">
          <a href="#" class="nav-logo-link"></a>
          <a href="/contactus" class="nav-logo-tagline">Contact Us</a>
        </div>
      </div>
      <div class="nav-right">
        <div id="nav-holiday">
          <a href="#"></a>
        </div>
      </div>
      <div class="nav-fill">
        <div id="nav-search">
          <form>
            <div class="nav-left">
              <span class="nav-search-label">All</span>
              <i class="fa fa-caret-down" aria-hidden="true"></i>
              <select id="nav-search-select">
                <option selected="selected" value="aps">All Products</option>
                <option value="keyboards-mice">Keyboards &amp; Mice</option>
                <option value="storage-devices">Storage Devices</option>
                <option value="audio-video-acc">Audio &amp; Video Accessories</option>
                <option value="cables">Cables &amp; Adapters</option>
                <option value="laptop-acc">Laptops &amp; Desktop Accessories</option>
              </select>
            </div>
           
          </form>
        </div>
      </div>
    </div>

    <nav id="nav-main">
      <div class="nav-left">
        <div class="nav-shop">
          <a class="nav-a" href="/items">
            Admin Add New Item 
            <i class="fa fa-caret-down" aria-hidden="true"></i>
          </a>
        </div>
      </div>
      
      <div class="nav-right">
        <a class="nav-a" href="#">
          <span>Hello. Sign in</span>
          Accounts &amp; Lists
          <i class="fa fa-caret-down" aria-hidden="true"></i>
        </a>
    
        <a class="nav-a cart" href="#">
          <span>0</span>
          Cart
        </a>

        
      
    </nav>
  </header>
  <h1> Hello, {{session('user')}}</h1><br>
    @if(Session::has('message'))
    <p class="alert {{ Session::get('alert-class','alert-info') }}">{{ Session::get('message')}}
    @endif
    
    <h1>Items</h1>

    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Description</th>
                <th>Category</th>
                <th>Price</th>
                <th>Image</th>
                <th></th>
                <th></th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->description }}</td>
                   
                    <td>{{ $item->category }}</td>
                    <td>{{ $item->price }}</td>
                    <td>
                        @if ($item->image)
                            <img src="{{ Storage::url($item->image) }}" alt="{{ $item->name }}" style="max-width: 100px; max-height: 100px;">
                        @else
                            No image available
                        @endif
                    </td>
                    <td>
                    <form action="{{ route('cart.add', $item->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary">Add to Cart</button>
                    </form>
                    </td>
                    <td><a href={{"updateitem/".$item['id']}}>Update</a></td>   
                    <td><a href={{"deleteitem/".$item['id']}}>Delete</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
    </body>
<footer>
  
</footer>
    

</html>
@endsection
