<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\ProjectRequest;
use App\Models\Category;
use App\Models\Project;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
public function index()
{
    return view('admin.projects.index', [
        'projects' => Project::with('category')->latest()->paginate(10),
    ]);
}

public function create()
{
    return view('admin.projects.create', [
        'categories' => Category::orderBy('name')->get(),
    ]);
}

public function store(ProjectRequest $request)
{
    $data = $request->safe()->except('image');

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('projects', 'public');
    }

    Project::create($data);

    return redirect()->route('admin.projects.index')->with('success', 'Projet créé.');
}

public function edit(Project $project)
{
    return view('admin.projects.edit', [
        'project'    => $project,
        'categories' => Category::orderBy('name')->get(),
    ]);
}

public function update(ProjectRequest $request, Project $project)
{
    $data = $request->safe()->except('image');

    if ($request->hasFile('image')) {
        if ($project->image) {
            Storage::disk('public')->delete($project->image);
        }
        $data['image'] = $request->file('image')->store('projects', 'public');
    }

    $project->update($data);

    return redirect()->route('admin.projects.index')->with('success', 'Projet mis à jour.');
}

public function destroy(Project $project)
{
    if ($project->image) {
        Storage::disk('public')->delete($project->image);
    }
    $project->delete();

    return redirect()->route('admin.projects.index')->with('success', 'Projet supprimé.');
}

public function toggle(Project $project)
{
    $project->update(['is_published' => ! $project->is_published]);

    return back()->with('success', $project->is_published ? 'Projet publié.' : 'Projet dépublié.');
}
}
