<?php

namespace App\Http\Controllers;
use App\Models\Cart; // use for Cart listing
use App\Models\History;
use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\User;

class CartController extends Controller
{
    public function checkout()
{
    // Get the authenticated user
    $user = auth()->user();

    // Get the cart session data
    $cartItems = session('cart');

    // Loop through each item in the cart and add it to the user history table
    foreach ($cartItems as $cartItem) {
        $item = Item::find($cartItem['id']);

        $userHistory = new History;
        $userHistory->user_id = $user->id;
        $userHistory->item_id = $item->id;
        $userHistory->item_name = $item->name;
        $userHistory->quantity = $cartItem['quantity'];
        $userHistory->item_price = $item->price;
        $userHistory->save();
    }

    // Clear the cart session data
    session()->forget('cart');

    // Redirect the user to the thank you page
    return redirect()->back()->with('success', 'Thank you for your purchase!');
}



    public function addToCart(Request $request)
    {
        $user = User::find($request->user_id);
        $item = Item::find($request->item_id);
        $quantity = $request->quantity;

        // Check if the item is already in the user's cart
        /*$existingCartItem = $user->cart()->where('item_id', $item->id)->first();

        if ($existingCartItem) {
            // If the item is already in the cart, update the quantity
            $existingCartItem->quantity += $quantity;
            $existingCartItem->save();
        } else {*/
            // If the item is not in the cart, create a new cart item
            $cartItem = new Cart([
                'user_id' => $user->id,
                'item_id' => $item->id,
                'quantity' => $quantity,
            ]);
            $cartItem->save();
        //}

        return redirect()->back()->with('success', 'Item added to cart!');
    }

    public function viewCart(Request $request)
    {
        $user = User::find($request->user_id);
        $cartItems = $user->cart;

        return view('cart')->with([
            'cartItems' => $cartItems,
        ]);
    }

    public function removeCartItem(Request $request)
    {
        $user = User::find($request->user_id);
        $cartItem = $user->cart()->where('item_id', $request->item_id)->first();

        if ($cartItem) {
            $cartItem->delete();
        }

        return redirect()->back()->with('success', 'Item removed from cart!');
    }















    /*
    // function for cart page
    public function cart()
    {
        $cartItems = Cart::getContent();
        $total = Cart::getTotal();

        return view('cart', compact('cartItems', 'total'));
    }

    //remove function for cart
    public function remove($id)
    {
        Cart::remove($id);

        return redirect()->back();
    }

    public function add($id)
    {
        $product = Item::findOrFail($id);

        Cart::add([
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'quantity' => 1,
            'attributes' => [
                'image' => $product->image,
            ]
        ]);

        return redirect()->back();
    }

   */
}

