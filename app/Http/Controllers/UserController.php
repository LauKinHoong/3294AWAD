<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\Item; // use for laptop_acc item

class UserController extends Controller
{   
    public function display($id){
        $user = User::findOrFail($id);
        return view('view_profile', ['user' => $user]);
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('edit_profile', ['user' => $user]);
    }
    
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Validate the form data
        $validate = $request->validate([
            // 'name' => 'required|'string|max:255',
            'password' => 'nullable|string|confirmed',
        ]);
            
        // Check if new password is not empty
        if (!empty($request->input('password'))) {
            // Hash the new password
            $user->password = Hash::make($validate['password']);
        }

        // Update the user's attributes 
        $user->name = $request->input('name');
        
        // Save the changes to the database
        $user->save();
    
        // Redirect the user back to their profile page
        return redirect()->route('view_profile', ['id' => $user->id])->with('success', 'Profile updated successfully.');
    }

    public function viewUsers() {
        $data = User::all();
        return view('viewUsers', ['users' => $data]);
    }

    public function addUser(Request $req) {
        $req->validate([
            'name' => 'required',
            'role' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed'
        ]);
        $user = new User;
        $user->name = $req->name;
        $user->email = $req->email;
        $user->password = Hash::make($req->password);
        $user->role = $req->role;
        $user->save();
        return redirect("viewUsers");
    }

    public function deleteUser($id) {
        $data = User::findOrFail($id);
        $data->delete();
        return redirect("viewUsers");
    }

    public function showUpdate($id) {
        $data = User::findOrFail($id);
        return view("updateUser", ['data' => $data]);
    }

    public function updateUser(Request $req) {
        $data = User::findOrFail($req->id);
        $req->validate([
            'name' => 'required',
            'role' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed'
        ]);
        // if($req->password != "") {
        //     $req->validate([
        //         'password' => 'required|min:8|confirmed'
        //     ]);
        //     $data->password = Hash::make($req->password);
        // }
        dd($data);
        $data->name = $req->name;
        $data->email = $req->email;
        $data->role = $req->role;
        $data->password = Hash::make($req->password);
        $data->save();
        
        return redirect("viewUsers");
    }

}
