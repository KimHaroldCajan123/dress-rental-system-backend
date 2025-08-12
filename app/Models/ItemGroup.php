<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemGroup extends Model
{
    use HasFactory;

    protected $guarded=[];
    protected $table = 'item_groups';
    protected $fillable = [
        'group_name',
    ];

    protected $primaryKey = 'group_id';

    public function item(){
        return $this->hasMany('App\Models\Items','group_id')->orderBy('created_at', 'desc');
    }
}