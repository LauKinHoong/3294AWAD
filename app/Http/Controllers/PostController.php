<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Gate; //to enable gater function
use Illuminate\Http\Request;
use App\Models\Item; // use for laptop_acc item

class PostController extends Controller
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

    /*
    public function homedata()
    {
        $items=Item::all();
        return view('computer', ['items'=>$items]);
    }
    */
}
