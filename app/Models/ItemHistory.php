<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemHistory extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $table = "item_history";

    public function item()
    {
        return $this->belongsTo('App\Models\Items', 'item_id');
    }
    
    

}