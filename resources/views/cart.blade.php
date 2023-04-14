@extends('layouts.app')

@section('title', 'Cart')

@section('content')
<h1> Hello, {{session('username')}}</h1><br>
    @if(Session::has('message'))
    <p class="alert {{ Session::get('alert-class','alert-info') }}">{{ Session::get('message')}}
    @endif
    @if(Session::has('success'))
    <p class="alert {{ Session::get('alert-class','alert-info') }}">{{ Session::get('success')}}
    @endif
    <table id="cart" class="table table-hover table-condensed">
        <thead>
        <tr>
            <th style="width:50%">Product</th>
            <th style="width:10%">Price</th>
            <th style="width:8%">Quantity</th>
            <th style="width:22%" class="text-center">Subtotal</th>
            <th style="width:10%"></th>
        </tr>
        </thead>
        <tbody>

        <?php $total = 0 ?>

        @if(session('cart'))
            @foreach(session('cart') as $id => $details)

                <?php $total += $details['price'] * $details['quantity'] ?>

                <tr>
                    <td data-th="Product">
                        <div class="row">
                            <div class="col-sm-3 hidden-xs">
                            <img src="{{ Storage::url( $details['image'] ) }}" alt="{{ $details['image'] }}" style="max-width: 100px; max-height: 100px;">
                            </div>
                            <div class="col-sm-9">
                                <h4 class="nomargin">{{ $details['name'] }}</h4>
                            </div>
                        </div>
                    </td>
                    <td data-th="Price">${{ $details['price'] }}</td>
                    <td data-th="Quantity">
                        <input type="number" value="{{ $details['quantity'] }}" class="form-control quantity" />
                    </td>
                    <td data-th="Subtotal" class="text-center">${{ $details['price'] * $details['quantity'] }}</td>
                    <td>
                    <form action="{{ route('cart.removecart', $details['id']) }}" method="POST">
                        @csrf
                        <button type="submit">Remove</button>
                    </form>
                    </td>
                </tr>
            @endforeach
        @endif

        </tbody>
        <tfoot>
        <tr class="visible-xs">
            <td class="text-center"><strong>Total {{ $total }}</strong></td>
        </tr>
        <tr>
            <td><a href="{{ url('/computer') }}" class="btn btn-warning"><i class="fa fa-angle-left"></i> Continue Shopping</a></td>
            <td colspan="2" class="hidden-xs"></td>
            <td class="hidden-xs text-center"><strong>Total ${{ $total }}</strong></td>
            <td><a href="{{ url('/checkout') }}" class="btn btn-warning"><i class="fa fa-angle-left"></i> Payment</a></td>
        </tr>
        </tfoot>
    </table>

@endsection