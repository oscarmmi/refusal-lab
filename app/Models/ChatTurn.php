<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatTurn extends Model
{
    protected $fillable = [
        'question',
        'decision',
        'category',
        'answer',
    ];
}
