<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Gate; //to enable gater function
use Illuminate\Http\Request;
use App\Models\Item; // use for laptop_acc item

class ItemController extends Controller
{
    //function for editing an item
    public function edit(Item $item)
    {
        $this->authorize('update-item', $item);
        return view('items.edit', ['item' => $item]);
        /*
        if (Gate::allows('isAdmin')){
            dd('Admin allowed');
        } else {
            dd('You are not Admin, You cant to do this');
        }*/
    }
    //function for deleting an item
    public function delete(Item $item)
    {
        //
        $this->authorize('update-item', $item);

        // Delete the item
        $item->delete();

        // Redirect to the items index page
        return redirect()->route('items.index');
        /*
        if (Gate::allows('isAdmin')){
            dd('Admin allowed');
        } else {
            dd('You are not Admin, You cant to do this');
        }
        */
    }

    public function deleteitem($id)
    {
        $data=Item::find($id);
        $data->delete();
        return redirect("computer");
    }

    public function showform($id)
    {
        $data=Item::find($id);
        return view ('updateitem', ['data'=>$data]);
    }

    public function updateitem(request $req)
    {
        $data=Item::find($req->id);
        $data->name=$req->name;
        $data->category=$req->category;
        $data->description=$req->description;
        $data->price=$req->price;
       
        if ($req->hasFile('image')) {
        $path = $req->file('image')->store('public/images');
        $data->image = $path;
        }
        $data->save();
        Session()->flash('message','Item had update successfully !');
        return redirect("computer");
    }

    public function addcart(request $item)
    {
        $data=Item::find($item->id);
        
    }

    public function create(request $idata)
    {
        $validated = $idata->validate([
            'name' => 'required|max:255',
            'category' => 'required',
            //'category2' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'

        ]);

       // Create a new item record in the database
        $item = new Item();
        $item->name = $validated['name'];
        $item->category = $validated['category'];
        //$item->category2 = $validated['category2'];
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

    public function homedata()
    {
        $item = Item::all();
        return view('computer', ['items'=>$item]);
    }
    /*
    public function homedata()
    {
        $items=Item::all();
        return view('computer', ['items'=>$items]);
    }
    */
}
