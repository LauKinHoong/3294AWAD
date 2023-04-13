<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $user = Auth::user();
        if($user->role == "user") {
            return view('home');
        }
        return view('adminsHome');

        /*
        // if($user->role == "user") {
        //     return view('home');
        // }
        $id = $user->id;

        // $url = route('home', ['id' => $id]);
        $url = 'home/'.strval($id);
        return redirect($url);
        */
    }
}
