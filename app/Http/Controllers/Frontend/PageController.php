<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Media;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index(): View
    {
        $abouts = About::orderBy('id', 'desc')->get();
        $mediasHome = Media::orderBy('id', 'desc')->take(3)->get();
        $projectsCount = Project::all()->count();
        $experiencesCount = Experience::all()->count();
        $services = Service::orderBy('id', 'desc')->with('skills')->get();
        $educations = Education::orderBy('id', 'desc')->get();
        $experiences = Experience::orderBy('id', 'desc')->get();
        $projects = Project::orderBy('id', 'desc')->get();
        $testimonials = Testimonial::orderBy('id', 'desc')->get();

        return view('frontend.pages.home.index', compact(
            'abouts',
            'mediasHome',
            'projectsCount',
            'experiencesCount',
            'services',
            'educations',
            'experiences',
            'projects',
            'testimonials'
        ));
    }
}
