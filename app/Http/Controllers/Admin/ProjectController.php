<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::orderBy('id', 'desc')->get();
        return view('admin.project.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.project.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'link' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $project = new Project();
        $project->title = $request->title;
        $project->description = $request->description;
        $project->link = $request->link;

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->getClientOriginalExtension();
            $request->image->move(public_path('images'), $imageName);
            $project->image = $imageName;
        }

        $project->save();

        return redirect()->route('admin.projects.index')->with('flash_message', 'Project created successfully.');
    }

    public function edit(Project $project)
    {
        return view('admin.project.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'link' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $project->title = $request->title;
        $project->description = $request->description;
        $project->link = $request->link;

        if ($request->hasFile('image')) {
            $oldImage = public_path('images/' . $project->image);
            if ($project->image && file_exists($oldImage)) {
                @unlink($oldImage);
            }
            $imageName = time() . '.' . $request->image->getClientOriginalExtension();
            $request->image->move(public_path('images'), $imageName);
            $project->image = $imageName;
        }

        $project->save();

        return redirect()->route('admin.projects.index')->with('flash_message', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        if ($project->image) {
            $oldImage = public_path('images/' . $project->image);
            if (file_exists($oldImage)) {
                @unlink($oldImage);
            }
        }
        $project->delete();
        return redirect()->route('admin.projects.index')->with('flash_message', 'Project deleted successfully.');
    }
}
