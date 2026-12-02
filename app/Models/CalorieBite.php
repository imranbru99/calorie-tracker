<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalorieBite extends Model
{
    protected $table = 'calorie_bites';

    protected $fillable = ['food', 'kcal', 'slot', 'guessed'];

    protected $casts = ['guessed' => 'boolean'];
}
