{{-- can insert header and footer --}}

@extends('layouts.app')

<div class="container">
    <form method="POST" action="{{route('update_profile', ['id' => $user->id])}}">
       
        @csrf

        <!-- the form will submit PUT request -->
        @method('PUT')

        <div class="row justify-content-center">
            <div class="col-md-12 border-right">
                <div class="p-3 py-5">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3>Edit Profile</h3>
                        <hr>
                    </div>

                    <div class="form-group">
                        <label for="username" class="label_view">Username:</label>
                        <input type="text" name="name" id="name" value="{{ $user->name }}" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" value="{{ $user->email }}" class="form-control" disabled>
                        <small class="form-text text-muted">Note: Email cannot made changes.</small>
                    </div>

                    <div class="form-group">
                        <label for="npassword">New Password</label>
                        <input type="password" name="password" id="password" class="form-control">
                    </div>  

                    <div class="form-group">
                        <label for="password_confirmation">Confirm New Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
                        @error('password')
                            <div class="text-danger">"Password No match with Confirmation Password"</div>
                        @enderror
                    </div>

                    <!-- back button let user back to previous page -->
                    <a href="{{ route('view_profile', ['id' => $user->id]) }}" class="btn btn-primary">Back</a>
                    
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    .container {
        width: 70% !important;
        background-color: #ffffff; 
        border: 0.5px solid #d3d3d3; 
        border-radius: 5px; 
        margin-top: 10px;
    },  
</style>
  