<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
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

    // temp(items management)

    public function create(request $idata)
    {
        $validated = $idata->validate([
            'name' => 'required|max:255',
            'category' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'

        ]);

       // Create a new item record in the database
        $item = new Item();
        $item->name = $validated['name'];
        $item->category = $validated['category'];
        $item->description = $validated['description'];
        $item->price = $validated['price'];
        
        // Handle the image upload if provided
       /* if ($data->hasFile('image')) {
            $imagePath = $data->file('image')->store('public/images');
            $item->image = $imagePath;
        }*/
        if ($idata->hasFile('image')) {
            $image = $idata->file('image');
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/images', $filename);
            $item->image = 'images/' . $filename;
        }

        $item->save();
        Session()->flash('message','New Item had successfully added !');
        
        return redirect('computer');
    }

    // use to display all product in home page
    public function homedata()
    {
        $item = Item::all();
        return view('computer', ['items'=>$item]);
    }
}
