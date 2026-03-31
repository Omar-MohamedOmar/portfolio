<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function edit()
    {
        $about = About::latest()->first();

        return view('admin.about.edit', compact('about'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name'        => 'nullable|string|max:255',
            'email'       => 'nullable|email|max:255',
            'phone'       => 'nullable|string|max:20',
            'address'     => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'summary'     => 'nullable|string|max:500',
            'tagline'     => 'nullable|string|max:255',
            'home_image'  => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'banner_image'=> 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'cv'          => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $about = About::latest()->first();
        if (!$about) {
            $about = new About();
        }

        $about->name        = $request->name;
        $about->email       = $request->email;
        $about->phone       = $request->phone;
        $about->address     = $request->address;
        $about->description = $request->description;
        $about->summary     = $request->summary;
        $about->tagline     = $request->tagline;

        // رفع الصور والملفات
        if ($request->hasFile('home_image') && $request->file('home_image')->isValid()) {
            $oldImage = public_path('images/' . $about->home_image);
            if ($about->home_image && file_exists($oldImage)) {
                @unlink($oldImage);
            }
            $fileName = time() . '_' . $request->file('home_image')->getClientOriginalExtension();
            $request->file('home_image')->move(public_path('images'), $fileName);
            $about->home_image = $fileName;
        }

        if ($request->hasFile('banner_image') && $request->file('banner_image')->isValid()) {
            $oldImage = public_path('images/' . $about->banner_image);
            if ($about->banner_image && file_exists($oldImage)) {
                @unlink($oldImage);
            }
            $fileName = time() . '_' . $request->file('banner_image')->getClientOriginalExtension();
            $request->file('banner_image')->move(public_path('images'), $fileName);
            $about->banner_image = $fileName;
        }

        if ($request->hasFile('cv') && $request->file('cv')->isValid()) {
            $oldFile = public_path('files/' . $about->cv);
            if ($about->cv && file_exists($oldFile)) {
                @unlink($oldFile);
            }
            $fileName = time() . '_' . $request->file('cv')->getClientOriginalExtension();
            $request->file('cv')->move(public_path('files'), $fileName);
            $about->cv = $fileName;
        }

        $about->save();

        return redirect()->route('admin.about.edit')->with('flash_message', 'About information updated successfully.');
    }
}
