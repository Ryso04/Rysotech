<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Project;
use App\Models\Service;

class PageController extends Controller
{
   public function home()
{
    return view('pages.home', [
        'services' => Service::published()->latest()->take(3)->get(),
        'projects' => Project::published()->with('category')->latest()->take(3)->get(),
    ]);
}

public function about()
{
    return view('pages.about');
}

public function services()
{
    return view('pages.services', [
        'services' => Service::published()->latest()->get(),
    ]);
}

public function portfolio(Request $request)
{
    $categories = Category::orderBy('name')->get();

    $projects = Project::published()
        ->with('category')
        ->when($request->category, fn ($q, $slug) =>
            $q->whereHas('category', fn ($c) => $c->where('slug', $slug)))
        ->latest()
        ->get();

    return view('pages.portfolio', [
        'projects'   => $projects,
        'categories' => $categories,
        'current'    => $request->category,
    ]);
}

public function project(string $slug)
{
    $project = Project::published()->with('category')->where('slug', $slug)->firstOrFail();

    return view('pages.project', compact('project'));
}
}
