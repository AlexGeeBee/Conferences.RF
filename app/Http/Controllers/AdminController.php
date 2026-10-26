<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Application;
use App\Models\Status;
use App\Models\RoomType;
use App\Models\PaymentMethod;

class AdminController extends Controller {

    public function index(Request $request) {
        $query = Application::query();

        if ($request->search) {
            $query->where('event', 'like', "%{$request->search}%");
        }
        if ($request->status) {
            $query->where('status_id', $request->status);
        }
        if ($request->room_type) {
            $query->where('room_type_id', $request->room_type);
        }
        if ($request->payment) {
            $query->where('payment_method_id', $request->payment);
        }

        if ($request->sort === 'date_asc') {
            $query->orderBy('event_date');
        }
        else {
            $query->orderBy('event_date', 'desc');
        }
        
        $apps = $query->paginate(8);

        $statuses = Status::all();
        $roomTypes = RoomType::all();
        $pms = PaymentMethod::all();
        return view('admin.index', [
            'applications' => $apps, 
            'statuses' => $statuses,
            'roomTypes' => $roomTypes,
            'paymentMethods' => $pms
            ]);
    }
}