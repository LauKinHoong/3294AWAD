@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            @can('isSuperAdmin')
            <div class="card">
                <div class="card-header">Update User</div>

                <div class="card-body">
                    <form action="updateUser" method="POST">
                        @csrf
                        <input type="hidden" name="id" value="{{$data['id']}}">
                        <table>
                            <tr>
                                <td>
                                    Username
                                </td>
                                <td>
                                    <input type="text" name="name" value="{{$data['name']}}" placeholder="Enter Name">
                                    <span>@error('name'){{$message}}@enderror</span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    User Role
                                </td>
                                <td>
                                    <select name="role" value="{{$data['role']}}">
                                        <option value="">--Select Role--</option>
                                        @if($data['role'] == "user")
                                        <option value="user" selected>User</option>
                                        @else
                                        <option value="user">User</option>
                                        @endif
                                        @if($data['role'] == "admin")
                                        <option value="admin" selected>Admin</option>
                                        @else
                                        <option value="admin">Admin</option>
                                        @endif
                                        @if($data['role'] == "superadmin")
                                        <option value="superadmin" selected>Superadmin</option>
                                        @else
                                        <option value="superadmin">Superadmin</option>
                                        @endif
                                    </select>
                                    <span>@error('role'){{$message}}@enderror</span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    Email Address
                                </td>
                                <td>
                                    {{$data['email']}}
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    New Password
                                </td>
                                <td>
                                    <input type="password" name="password" placeholder="Enter Password">
                                    <span>@error('password'){{$message}}@enderror</span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    Confirm New Password
                                </td>
                                <td>
                                    <input type="password" name="password_confirmation" placeholder="Re-enter Password">
                                </td>
                            </tr>
                        </table>
                        <button type="submit">Update</button>
                    </form>
                    <a href ="/viewUsers">Cancel</a>
                </div>
            </div>
            @endcan
        </div>
    </div>
</div>
@endsection
