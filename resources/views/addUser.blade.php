@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            @can('isSuperAdmin')
            <div class="card">
                <div class="card-header">Create New User</div>

                <div class="card-body">
                    <form action="addUser" method="POST">
                        @csrf
                        <table>
                            <tr>
                                <td>
                                    Username
                                </td>
                                <td>
                                    <input type="text" name="name" placeholder="Enter Name">
                                    <span>@error('name'){{$message}}@enderror</span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    User Role
                                </td>
                                <td>
                                    <select name="role">
                                        <option value="">--Select Role--</option>
                                        <option value="user">User</option>
                                        <option value="admin">Admin</option>
                                        <option value="superadmin">Superadmin</option>
                                    </select>
                                    <span>@error('role'){{$message}}@enderror</span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    Email Address
                                </td>
                                <td>
                                    <input type="email" name="email" placeholder="Enter Email">
                                    <span>@error('email'){{$message}}@enderror</span>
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
                        <button type="submit">Add</button>
                    </form>
                    <a href ="/viewUsers">Cancel</a>
                </div>
            </div>
            @endcan
        </div>
    </div>
</div>
@endsection
