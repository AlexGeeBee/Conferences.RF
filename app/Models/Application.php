<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Review;
use App\Models\PaymentMethod;
use App\Models\RoomType;
use App\Models\Status;
use App\Models\User;
use Illuminate\Database\Eloquent\SoftDeletes;

class Application extends Model {

    use SoftDeletes;
    
    public $timestamps = false;

    public function review() {
        return $this->hasOne(Review::class);
    }

    public function paymentMethod() {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function roomType() {
        return $this->belongsTo(RoomType::class);
    }

    public function status() {
        return $this->belongsTo(Status::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

}
