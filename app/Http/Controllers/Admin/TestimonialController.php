<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TestimonialStoreRequest;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::orderBy('id', 'desc')->get();
        return view('admin.testimonial.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.testimonial.create');
    }

    public function store(TestimonialStoreRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->getClientOriginalExtension();
            $request->image->move(public_path('images'), $imageName);
            $data['image'] = $imageName;
        }


        Testimonial::create($data);

        return redirect()->route('admin.testimonials.index')->with('flash_message', 'Testimonial created successfully.');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonial.edit', compact('testimonial'));
    }

    public function update(TestimonialStoreRequest $request, Testimonial $testimonial)
    {
        $data = $request->validated();
        if ($request->hasFile('image')) {
            $oldImage = public_path('images/' . $testimonial->image);
            if ($testimonial->image && file_exists($oldImage)) {
                @unlink($oldImage);
            }
            $imageName = time() . '.' . $request->image->getClientOriginalExtension();
            $request->image->move(public_path('images'), $imageName);
            $data['image'] = $imageName;
        }
        $testimonial->update($data);

        return redirect()->route('admin.testimonials.index')->with('flash_message', 'Testimonial updated successfully.');
    }

    public function destroy(Testimonial $testimonial)
    {
        if ($testimonial->image) {
            $oldImage = public_path('images/' . $testimonial->image);
            if (file_exists($oldImage)) {
                @unlink($oldImage);
            }
        }
        $testimonial->delete();
        return redirect()->route('admin.testimonials.index')->with('flash_message', 'Testimonial deleted successfully.');
    }
}
