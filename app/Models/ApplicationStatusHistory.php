<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Status;
use App\Models\Application;

class ApplicationStatusHistory extends Model
{
    protected $table = 'application_status_history';
    public $timestamps = false;

    public function status() {
        return $this->belongsTo(Status::class);
    }

    public function application() {
        return $this->belongsTo(Application::class);
    }
}
