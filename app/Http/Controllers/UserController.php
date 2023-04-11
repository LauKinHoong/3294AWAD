<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
//use App\Models\User;
use App\Models\Item; // use for laptop_acc item

class UserController extends Controller
{
    // use to display all product in home page
    public function homedata()
    {
        $item = Item::all();
        return view('computer', ['items'=>$item]);
    }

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

       
}   