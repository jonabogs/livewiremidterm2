<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\hasFactory;

class Post extends Model
{
    use hasFactory;

    protected $fillable = [
        'title',
        'content',
        'is_archived',
        'user_id'
    ];
    public function user(){
        return $this->belongsTo(User::class);
    }
}
