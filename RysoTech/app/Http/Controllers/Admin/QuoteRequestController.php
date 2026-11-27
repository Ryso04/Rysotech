<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\QuoteRequest;
use Illuminate\Validation\Rule;

class QuoteRequestController extends Controller
{
public function index(Request $request)
{
    $status = $request->status;

    $quotes = QuoteRequest::query()
        ->when(in_array($status, QuoteRequest::STATUSES, true), fn ($q) => $q->where('status', $status))
        ->latest()
        ->paginate(15)
        ->withQueryString();

    return view('admin.quote-requests.index', compact('quotes', 'status'));
}

public function show(QuoteRequest $quoteRequest)
{
    return view('admin.quote-requests.show', ['quote' => $quoteRequest]);
}

public function updateStatus(Request $request, QuoteRequest $quoteRequest)
{
    $data = $request->validate([
        'status' => ['required', Rule::in(QuoteRequest::STATUSES)],
    ]);

    $quoteRequest->update($data);

    return back()->with('success', 'Statut mis à jour : ' . $quoteRequest->status_label . '.');
}
}
