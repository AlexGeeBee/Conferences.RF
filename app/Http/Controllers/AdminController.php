<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Application;
use App\Models\Status;
use App\Models\RoomType;
use App\Models\PaymentMethod;
use App\Models\Contact;
use App\Models\ApplicationStatusHistory;
use App\Models\User;

class AdminController extends Controller {

    public function index(Request $request) {
        $query = Application::query();
        $status_history = ApplicationStatusHistory::all();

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

        $statuses = Status::pluck('name', 'id')->all();
        $statuses_all = Status::all();
        $roomTypes = RoomType::all();
        $pms = PaymentMethod::all();
        return view('admin.index', [
            'applications' => $apps, 
            'statuses' => $statuses,
            'statuses_all' => $statuses_all,
            'roomTypes' => $roomTypes,
            'paymentMethods' => $pms,
            'status_history' => $status_history
            ]);
    }

    public function appealsIndex() {
        $appeals = Contact::all();
        return view('admin.appeals', ['appeals' => $appeals]);
    }

    public function allUsers() {
        $users = User::withTrashed()->get();
        return view('admin.users', ['users' => $users]);
    }

    public function deleteUser(Request $request, int $id) {

        if (auth()->user()->id == $id) {
            return redirect('users')->with('error', 'Вы не можете удалить себя');
        }
        $user = User::findOrFail($id);
        $user->delete();

        return redirect('/users')->with('success', 'Пользователь удален');
    }

    public function restoreUser(Request $request, int $id) {
        $user = User::withTrashed()->find($id);
        $user->restore();

        return redirect('/users')->with('success', 'Пользователь восстановлен');
    }

    public function rejectApp(Request $request, int $id) {
        $validated = $request->validate(['reject_reason' => 'required|string|max:255']);

        $app = Application::findOrFail($id);
        $app->rejection_reason = $validated['reject_reason'];
        $app->status_id = 4;
        $app->save();

        $history_record = new ApplicationStatusHistory();
        $history_record->application_id = $id;
        $history_record->status_id = 4;
        $history_record->save();

        return redirect('/admin')->with('success', 'Заявка отклонена');
    }

    public function restoreApp(Request $request, int $id) {
        $app = Application::findOrFail($id);
    }
}