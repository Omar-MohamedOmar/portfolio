<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use Illuminate\Http\Request;

class ExperienceController extends Controller
{
    public function index()
    {
        $experiences = Experience::orderBy('id', 'desc')->get();
        return view('admin.experience.index', compact('experiences'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'company' => 'required|string|max:255',
            'period' => 'required|string|max:255',
            'position' => 'required|string|max:255'
        ]);

        Experience::create([
            'company' => $request->company,
            'period' => $request->period,
            'position' => $request->position
        ]);

        return redirect()->route('admin.experiences.index')->with('flash_message', 'Experience created successfully.');
    }

    public function update(Request $request, Experience $experience)
    {
        $request->validate([
            'company' => 'required|string|max:255',
            'period' => 'required|string|max:255',
            'position' => 'required|string|max:255'
        ]);

        $experience->update([
            'company' => $request->company,
            'period' => $request->period,
            'position' => $request->position
        ]);

        return redirect()->route('admin.experiences.index')->with('flash_message', 'Experience updated successfully.');
    }

    public function destroy(Experience $experience)
    {
        $experience->delete();
        return redirect()->route('admin.experiences.index')->with('flash_message', 'Experience deleted successfully.');
    }
}
