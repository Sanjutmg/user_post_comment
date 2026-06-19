<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;

    // User has many posts
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    // User has many comments
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}