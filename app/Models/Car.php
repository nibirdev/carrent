<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;



class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id',
        'car_name',
        'slug',
        'daily_rent_price',
        'image',
        'color',
        'year',
        'type',
        'model',
        'brand',
        'people',
        'speed',
        'latitude',
        'longitude',
        'status',
        'is_verified'
    ];


    // Automatically create slug from car_name
    // protected static function booted()
    // {
    //     static::creating(function ($car) {
    //         $car->slug = Str::slug($car->car_name . '-' . uniqid());
    //     });
    // }

    // Relationship to agent
    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }
}
