@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html lang="en">
@extends('layouts.app')
@section('content')
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link rel="stylesheet" href="{{ asset('css/nicestyle.css') }}">
        <title>Easy Sales Charity. Spend more. Save more.</title>
        
    </head>
    
    <body>
        <a id="banner" href="#"></a>
        <!-- Main body -->
        <header>
    <a id="nav-top"></a>

    <div id="nav-belt">
      <div class="nav-left">
        <div id="nav-logo">
          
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
            <div class="nav-right">
              <i class="fa fa-search" aria-hidden="true"></i>
              <input type="submit">
            </div>
            <div class="nav-fill">
              <input type="text" autocomplete="off">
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
      </div>
      
    </nav>
  </header>
  <h1> Hello, {{session('user_id')}}</h1><br>
    @if(Session::has('message'))
    <p class="alert {{ Session::get('alert-class','alert-info') }}">{{ Session::get('message')}}
    @endif
    </body>
    <h1>Items</h1>

    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Image</th>
                <th></th>
                <th></th>
                
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->description }}</td>
                    <td>{{ $item->price }}</td>
                    <td>
                        @if ($item->image)
                            <img src="{{ Storage::url($item->image) }}" alt="{{ $item->name }}" style="max-width: 100px; max-height: 100px;">
                        @else
                            No image available
                        @endif
                    </td>
                    <td><a href={{"updateitem/".$item['id']}}>Update</a></td>   
                    <td><a href={{"deleteitem/".$item['id']}}>Delete</a></td>
                    <td><a href={{ "addCart/".$item['id']}}>Add to cart</a></p>
                </tr>
            @endforeach
        </tbody>
    </table>
    </body>
<footer> 
</footer>    
</html>
@endsection
