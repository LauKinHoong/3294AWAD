@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            @can('isSuperAdmin')
            <div class="card">
                <div class="card-header">User List</div>
                <div class="card-body">
                    <a href ="/addUser">New User</a>
                    <table>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Email</th>
                            <th>Password</th>
                            <th>Actions</th>
                        </tr>
                        @foreach($users as $user)
                        <tr>
                            <td>{{$user['id']}}</td>
                            <td>{{$user['name']}}</td>
                            <td>{{$user['role']}}</td>
                            <td>{{$user['email']}}</td>
                            <td>Encrpted</td>
                            <td>
                                <a href={{"deleteUser/".$user['id']}}>Delete</a>
                                <a href={{"updateUser/".$user['id']}}>Update</a>
                            </td>
                        </tr>
                        @endforeach
                    </table>
                </div>
            </div>
            @endcan
        </div>
    </div>
</div>
@endsection
