<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
// This allows the 'task' and 'is_completed' fields to be saved via Todo::create()
    protected $fillable = ['task', 'is_completed'];
}
