<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function index() : View
    {
        $medias = Media::latest()->get();
        return view('admin.media.index', compact('medias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'link' => 'required|url|max:255',
            'icon' => 'required|string|max:255',
        ]);

        Media::create([
            'link' => $request->link,
            'icon' => $request->icon,
        ]);

        return redirect()->route('admin.medias.index')->with('flash_message', 'Media added successfully.');
    }

    public function destroy(Media $media)
    {
        $media->delete();
        return redirect()->route('admin.medias.index')->with('flash_message', 'Media deleted successfully.');
    }
}
