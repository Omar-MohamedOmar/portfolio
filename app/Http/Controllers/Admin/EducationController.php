<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Education;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    public function index()
    {
        $educations = Education::orderBy('id', 'desc')->get();
        return view('admin.education.index', compact('educations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'institution' => 'required|string|max:255',
            'period' => 'required|integer',
            'degree' => 'required|string|max:255',
            'department' => 'nullable|string|max:255',
        ]);

        Education::create([
            'institution' => $request->institution,
            'period' => $request->period,
            'degree' => $request->degree,
            'department' => $request->department,
        ]);

        return redirect()->route('admin.educations.index')->with('flash_message', 'Education created successfully.');
    }

    public function update(Request $request, Education $education)
    {
        $request->validate([
            'institution' => 'required|string|max:255',
            'period' => 'required|integer',
            'degree' => 'required|string|max:255',
            'department' => 'nullable|string|max:255',
        ]);

        $education->update([
            'institution' => $request->institution,
            'period' => $request->period,
            'degree' => $request->degree,
            'department' => $request->department,
        ]);

        return redirect()->route('admin.educations.index')->with('flash_message', 'Education updated successfully.');
    }

    public function destroy(Education $education)
    {
        $education->delete();
        return redirect()->route('admin.educations.index')->with('flash_message', 'Education deleted successfully.');
    }
}
