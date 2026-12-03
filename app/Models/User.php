<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use App\Models\Application;
use App\Models\Role;
use Illuminate\Support\Facades\App;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable {

    use SoftDeletes;

    protected static function booted() {
        static::deleting(function($user) {
            $user->applications()->delete();
        });
        static::restoring(function($user) {
            $user->applications()->withTrashed()->restore();
        });
    }

    public $timestamps = false;
    protected $fillable = ['login', 'password', 'name', 'phone', 'email'];

    public function applications() {
        return $this->hasMany(Application::class);
    }

    public function role() {
        return $this->belongsTo(Role::class);
    }
}