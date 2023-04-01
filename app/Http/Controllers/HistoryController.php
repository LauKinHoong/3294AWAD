<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


use App\Models\History; //Import model

class HistoryController extends Controller
{
    //Get and return all history
    function getAll(){
        return History::all();
    }

    //Function to get the history from a user
    public static function get($user_id){

        $data=History::where('user_id',$user_id)
        ->orderBy('id', 'desc') //order in descending order, the latest history will show on top
        ->get(); //get and fIlter out data by user id
        
        return $data; //return view
    }
}
