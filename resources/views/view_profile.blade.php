{{-- can insert header and footer --}}

<!-- inherit layouts/app.blade.php to use structure and share elements -->
@extends('layouts.app')

@section('style')
  <style>
    label.label_view {
      font-size:18px  ;
      display: flex !important;
      justify-content: flex-start !important;
    }

    input.text_view{
      font-size:18px;
      display: flex !important; 
      justify-content: flex-start !important;
    }

    th.thead_view{
      border: 0.5px solid #d3d3d3;
    }
  </style>
@endsection

<!-- container with a centered row, use all 12 column in Bootstrap grid, set padding -->
<div class ="container" style="width: 70% !important; background-color: #ffffff; border: 0.5px solid #d3d3d3; border-radius: 5px; margin-top: 10px;">
  <div class="row justify-content-center border border-1 rounded">
    <div class="col-md-12 border-right">
      <div class="p-3 py-5">
        <div class="d-flex justify-content-between align-items-center">
          <h3>My Profile</h3>
          <h5>Manage My Account </h5>
          <hr>
        </div>

        <div class="col-md-12 label_view">
          <!-- take 2 column from 12 column -->
          <label for="username" class="col-md-2 label_view">Username:</label>
          <input type="text" id="name" class="col-md-6 text_view" value="{{$user->name}}" disabled>
        </div>
        
        <div class="col-md-12 text-center" style="margin-top: 30px;">
          <label for="email" class="col-md-2 label_view">Email Address:</label>
          <input type="email" id="email" class="col-md-6 text_view" value="{{$user->email}}" disabled>
        </div>

        <div class="col-md-12" style="margin-top: 30px; margin-bottom: 15px">
          <div class="col-md-8 text-left">
            <!-- create button to edit profile route with id parameter -->
            <a href="{{ route('edit_profile', ['id' => $user->id]) }}" class="btn btn-primary" style="margin-right: 15px;">Edit Profile</a>
          </div>
        </div>
      </div>
    </div> 
  </div>
</div>
  
<div class ="container" style="width: 70% !important; background-color: #ffffff; border: 0.5px solid #d3d3d3; border-radius: 5px; margin-top: 10px;">
  <div class="row justify-content-center">
    <div class="col-md-12 border-right">
      <div class="p-3 py-5">
        <div class="d-flex justify-content-between align-items-center">
          <h3>Recent Orders</h3>
        </div>

        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr>
                <th class="col-md-2 thead_view">Item ID #</th>
                <th class="col-md-2 thead_view">Name</th>
                <th class="col-md-2 thead_view">Quantity</th>
                <th class="col-md-2 thead_view">Date</th>
                <th class="col-md-2 thead_view">Total (RM)</th>
              </tr>
            </thead>
            <tbody>
              {{-- assume $DB_array is a colletion of Purchase Item
              use foreach to loop through the array  --}}

              {{-- @foreach ($DB_array as $key)
                  <tr>
                      <td class="col-md-2">{{ $key["item_id"] }}</td>
                      <td class="col-md-2">{{ $key["item_name"] }}</td>
                      <td class="col-md-2">{{ $key["quantity"] }}</td>
                      <td class="col-md-2">{{ $key["date"]}}</td>
                      <td class="col-md-2">{{ $key["total"]}}</td> //total = price x quantity
                  </tr>
              @endforeach --}}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>


