<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    /** @use HasFactory<\Database\Factories\ItemFactory> */
    use HasFactory;
    protected $fillable = [
        'name',
        'image',
        'unit',
        'stock',
        'min_stock',
        'location',
        'weight',
        'buy_price',
        'sell_price',
        'description',
        'category_id',
    ];
    function category()
    {
        return $this->belongsTo(Category::class);
    }

}
