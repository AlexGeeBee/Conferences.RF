<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Http\Requests\StoreContactRequest;

class ContactController extends Controller {
    // public function index() {
    //     return view('contact');
    // }

    public function store(StoreContactRequest $request) {
        $validated = $request->validated();

        $file = null;
        if ($request->hasFile('file')) {
            $file = $request->file('file')->store('files', 'public');
        }

        $contact = new Contact();
        $contact->name = $validated['name'];
        $contact->email = $validated['email'];
        $contact->text = $validated['text'];
        $contact->file_path = $file;
        $contact->save();

        return redirect ('/contact')->with('success', 'Данные успешно отправлены');
    }
}