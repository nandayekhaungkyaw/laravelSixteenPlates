<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meal extends Model
{
    protected $fillable = [
        'name',
        'price',
        'category',
        'description',
        'image',
        // add other columns you insert in seeder
    ];
}
