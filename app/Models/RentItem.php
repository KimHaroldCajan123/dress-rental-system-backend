<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RentItem extends Model
{
    use HasFactory;
    protected $fillable = ['item_id'];

    protected $primaryKey = 'rental_item_id';
}