<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use App\Models\Application;
use Illuminate\Support\Facades\App;

class User extends Authenticatable {

    public $timestamps = false;
    protected $fillable = ['login', 'password', 'name', 'phone', 'email'];

    public function applications() {
        return $this->hasMany(Application::class);
    }
}