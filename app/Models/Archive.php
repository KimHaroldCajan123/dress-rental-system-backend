<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Archive extends Model
{
    use HasFactory;

    protected $table = 'archives';
    protected $guarded = [];

    protected $primaryKey = 'archive_id';
        
    public function items (){
        return $this->belongsTo('App\Models\Items','item_id');
    }
}