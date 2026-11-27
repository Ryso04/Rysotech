<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreQuoteRequest;
use App\Models\QuoteRequest;
use App\Models\Service;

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
    QuoteRequest::create($request->safe()->except('website') + ['status' => 'pending']);

    return redirect()->route('quote')
        ->with('success', 'Merci ! Votre demande de devis a bien été enregistrée. Nous vous contacterons très bientôt.');
}
}
