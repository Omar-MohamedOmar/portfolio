<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->get('search');
        $perPage = 2;
        if (!empty($keyword)) {
            $skills = Skill::where('name', 'LIKE', "%$keyword%")
                ->orderBy('id', 'desc')
                ->paginate($perPage);
        } else {
            $skills = Skill::with('service')->orderBy('id', 'desc')->paginate($perPage);
            $services = Service::all();
        }
        return view('admin.skill.index', compact('skills', 'services'))->with('1', (request()->input('page', 1) - 1) * 2);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'proficiency' => 'required|integer|min:0|max:100',
            'service_id' => 'required|exists:services,id',
        ]);

        Skill::create([
            'name' => $request->name,
            'proficiency' => $request->proficiency,
            'service_id' => $request->service_id
        ]);

        return redirect()->route('admin.skills.index')->with('flash_message', 'Skill added successfully.');
    }

    public function update(Request $request, Skill $skill)
    {
        $request->validate([
            'name' => 'required',
            'proficiency' => 'required|integer|min:0|max:100',
            'service_id' => 'required|exists:services,id',
        ]);

        $skill->update([
            'name' => $request->name,
            'proficiency' => $request->proficiency,
            'service_id' => $request->service_id
        ]);

        return redirect()->route('admin.skills.index')->with('flash_message', 'Skill updated successfully.');
    }

    public function destroy(Skill $skill)
    {
        $skill->delete();
        return redirect()->route('admin.skills.index')->with('flash_message', 'Skill deleted successfully.');
    }
}
