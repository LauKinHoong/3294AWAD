@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Hi, {{session('username')}}</div>

                <div class="card-body">
                    Welcome to OCAS.
                </div>
            </div>
            @can('isUser')
            <div class="card">
                <div class="card-header">User's functions</div>

                <div class="card-body">
                    Only users can see this
                </div>
            </div>
            @else
            <div class="card">
                <div class="card-header">Admin's functions</div>

                <div class="card-body">
                    Only admins and superadmin can see this
                </div>
            </div>
            @endcan
            @can('isSuperAdmin')
            <div class="card">
                <div class="card-header">Superadmin's functions</div>

                <div class="card-body">
                    <a href ="/viewUsers"> View Users</a>
                </div>
            </div>
            @endcan
            <div class="card">
                <div class="card-body">
                    <a href ="/computer"> Visit Store</a>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
