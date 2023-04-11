<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class History extends Model
{
    use HasFactory;
    public $table="history";    //Declare table name

    //Function to get item from history
    public function getItem(){
        
        return $this->hasOne('App\Models\Item');    //One to one relationship
    }
}
