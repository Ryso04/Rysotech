<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
 use App\Models\Project;

class SitemapController extends Controller
{
public function index()
{
    $pages = [
        route('home'),
        route('about'),
        route('services'),
        route('portfolio'),
        route('contact'),
        route('quote'),
    ];

    $projects = Project::published()->get(['slug', 'updated_at']);

    return response()
        ->view('sitemap', compact('pages', 'projects'))
        ->header('Content-Type', 'application/xml');
}
}
