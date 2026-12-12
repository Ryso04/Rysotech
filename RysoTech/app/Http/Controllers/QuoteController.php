<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreQuoteRequest;
use App\Models\QuoteRequest;
use App\Models\Service;
use App\Models\Setting;
use App\Mail\NewQuoteNotification;
use Illuminate\Support\Facades\Mail;

class QuoteController extends Controller
{
public function create()
{
    return view('pages.quote', [
        'services' => Service::published()->orderBy('title')->get(),
    ]);
}

public function store(StoreQuoteRequest $request)
{
    $quote = QuoteRequest::create($request->safe()->except('website') + ['status' => 'pending']);

    $to = Setting::where('key', 'contact_email')->value('value');

    if ($to) {
        try {
            Mail::to($to)->send(new NewQuoteNotification($quote));
        } catch (\Throwable $e) {
            report($e);
        }
    }

    return redirect()->route('quote')
        ->with('success', 'Merci ! Votre demande de devis a bien été enregistrée. Nous vous contacterons très bientôt.');
}
}
