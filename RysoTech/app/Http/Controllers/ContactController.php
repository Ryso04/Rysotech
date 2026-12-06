<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ContactRequest;
use App\Models\Message;
use App\Models\Setting;
use App\Mail\NewMessageNotification;
use Illuminate\Support\Facades\Mail;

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
    $message = Message::create($request->safe()->except('website'));

    $to = Setting::where('key', 'contact_email')->value('value');

    if ($to) {
        try {
            Mail::to($to)->send(new NewMessageNotification($message));
        } catch (\Throwable $e) {
            report($e); // note l'erreur dans laravel.log sans bloquer le visiteur
        }
    }

    return redirect()->route('contact')
        ->with('success', 'Merci ! Votre message a bien été envoyé. Nous vous répondrons rapidement.');
}
}
