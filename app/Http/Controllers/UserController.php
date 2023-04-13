<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
//use App\Models\Item; // use for laptop_acc item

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
    
}
