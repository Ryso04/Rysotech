<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ContactRequest;
use App\Models\Message;
use App\Models\Setting;

class ContactController extends Controller
{
public function show()
{
    return view('pages.contact', [
        'settings' => Setting::pluck('value', 'key'),
    ]);
}

public function store(ContactRequest $request)
{
    Message::create($request->safe()->except('website'));

    return redirect()->route('contact')
        ->with('success', 'Merci ! Votre message a bien été envoyé. Nous vous répondrons rapidement.');
}
}
