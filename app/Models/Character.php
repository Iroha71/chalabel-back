<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable('user_id', 'name', 'gender', 'role', 'backbone', 'description')]
class Character extends Model
{
    use HasFactory;
}
