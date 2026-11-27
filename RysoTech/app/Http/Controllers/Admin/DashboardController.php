<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
 use App\Models\Message;
use App\Models\Project;
use App\Models\QuoteRequest;
use App\Models\Service;

class DashboardController extends Controller
{
public function index()
{
    return view('admin.dashboard', [
        'servicesCount'  => Service::count(),
        'projectsCount'  => Project::count(),
        'unreadMessages' => Message::whereNull('read_at')->count(),
        'pendingQuotes'  => QuoteRequest::where('status', 'pending')->count(),
        'latestMessages' => Message::latest()->take(5)->get(),
        'latestQuotes'   => QuoteRequest::latest()->take(5)->get(),
    ]);
}
}
