<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MealTime extends Model
{
    use HasFactory;

    protected $fillable = [
        'level',
        'breakfast',
        'lunch',
        'dinner',
        'meal_type',
        'time_range',
        'number_of_students',
    ];
    public function orders()
    {
        return $this->hasMany(Order::class, 'meal_time_id');
    }
}
