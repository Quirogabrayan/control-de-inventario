<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Post;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Relación
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    // Campos permitidos
    protected $fillable = [
        'name',
        'email',
        'password',
        'foto_perfil',
    ];
}
