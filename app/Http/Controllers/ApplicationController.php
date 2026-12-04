<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use App\Models\PaymentMethod;
use App\Models\RoomType;
use App\Models\Review;
use App\Models\ApplicationStatusHistory;

class ApplicationController extends Controller {
    public function index() {
        $apps = auth()->user()->applications;
        return view('applications.index', ['applications' => $apps]);
    }

    public function create() {
        $pays = PaymentMethod::pluck('name', 'id')->all();
        $rooms = RoomType::pluck('name', 'id')->all();

        return view('applications.create', ['payment_methods' => $pays, 'room_types' => $rooms]);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'event' => 'required|string|max:50',
            'event_date' => 'required|date|after_or_equal:today',
            'room_type' => 'required|integer|exists:room_types,id',
            'payment_method' => 'required|integer|exists:payment_methods,id'
        ], [
            'event.required' => 'Название должно быть заполнено',
            'event.string' => 'Название должно быть строкой',
            'event.max' => 'Название не должно быть длиннее 50 символов',
            'event_date.required' => 'Нужно выбрать дату конференции',
            'event_date.date' => 'Дата должна быть в формате даты',
            'event_date.after_or_equal' => 'Дата должна быть не раньше сегодняшнего дня',
            'room_type.required' => 'Нужно выбрать тип помещения',
            'room_type.integer' => 'Тип помещения должен быть в числовом формате',
            'room_type.exists' => 'Тип помещения не существует',
            'payment_method.required' => 'Нужно выбрать способ оплаты',
            'payment_method.integer' => 'Способ оплаты должен быть в числовом формате',
            'payment_method.exists' => 'Способ оплаты не существует',
        ]);

        $app = new Application();
        $app->event = $validated['event'];
        $app->event_date = $validated['event_date'];
        $app->user_id = auth()->id();
        $app->room_type_id = $validated['room_type'];
        $app->payment_method_id = $validated['payment_method'];
        $app->save();

        return redirect('/')->with('success', 'Заявка успешно создана');
    }

    public function update(Request $request, int $id) {
        $validated = $request->validate([
            'status' => 'required|integer|exists:statuses,id'
        ]);

        $app = Application::findOrFail($id);
        if ($app->status_id == $validated['status']) {
            return redirect('/admin')->with('error', 'Заявка уже имеет такой статус');
        }
        $app->status_id = $validated['status'];
        $app->save();
        
        $history_record = new ApplicationStatusHistory();
        $history_record->application_id = $id;
        $history_record->status_id = $validated['status'];
        $history_record->save();

        return redirect('/admin')->with('success', 'Статус заявки обновлен');
    }

    public function storeReview(Request $request , int $id) {
        $validated = $request->validate(['review' => 'required|string|max:255'], [
            'review.required' => 'Текст отзыва не может быть пустым',
            'review.max' => 'Текст отзыва не должен быть длиннее 255 символов'
        ]);

        $review = new Review();
        $review->text = $validated['review'];
        $review->application_id = $id;
        $review->save();

        return redirect('/applications')->with('success', 'Отзыв успешно оставлен');
    }

    public function editReview(Request $request, int $id) {
        $validated = $request->validate(['review' => 'required|string|max:255'], [
            'review.required' => 'Текст отзыва не может быть пустым',
            'review.max' => 'Текст отзыва не должен быть длиннее 255 символов'
        ]);
        $app = Application::findOrFail($id);
        $review = $app->review;
        $review->text = $validated['review'];
        $review->save();

        return redirect('/applications')->with('success', 'Отзыв успешно изменен');
    }

    public function delete(int $id) {
        $app = Application::findOrFail($id);
        $app->delete();
        $app->status_id = 5;
        $app->save();

        $history_record = new ApplicationStatusHistory();
        $history_record->application_id = $id;
        $history_record->status_id = 5;
        $history_record->save();

        return redirect('/applications')->with('success', 'Заявка отменена');
    }

    public function showEdit(int $id) {
        $app = Application::findOrFail($id);
        $room_types = RoomType::pluck('name', 'id')->all();
        $pays = PaymentMethod::pluck('name', 'id')->all();
        return view('applications.edit', ['application' => $app, 'room_types' => $room_types, 'payment_methods' => $pays]);
    }

    public function edit(Request $request, int $id) {
        $validated = $request->validate([
            'event' => 'required|string|max:50',
            'event_date' => 'required|date|after_or_equal:today',
            'room_type' => 'required|integer|exists:room_types,id',
            'payment_method' => 'required|integer|exists:payment_methods,id'
        ]);

        $app = Application::findOrFail($id);
        $app->event = $validated['event'];
        $app->event_date = $validated['event_date'];
        $app->room_type_id = $validated['room_type'];
        $app->payment_method_id = $validated['payment_method'];
        $app->save();

        return redirect('/applications')->with('success', 'Заявка успешно изменена');
    }
}