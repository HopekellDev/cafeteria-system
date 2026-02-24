<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference',
        'user_id',
        'menu_id',

        // ✅ NEW
        'meal_time_id',
        'extra_note',

        'meal_type',
        'order_date',
        'status',
    ];


    protected $casts = ['order_date'=>'date'];


    // Optional relationships
    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
