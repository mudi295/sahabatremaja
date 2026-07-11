<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Program;
use App\Models\Gallery;
use App\Models\Team;
use App\Models\Testimonial;
use App\Models\Setting;
use App\Models\Profile;
use App\Models\Statistic;

class HomeController extends Controller
{
    public function index()
    {
        $recruitingPrograms = Program::recruiting()
            ->withCount('applications')
            ->latest()
            ->get()
            ->filter(fn (Program $p) => $p->isRecruiting())
            ->take(3)
            ->values();

        return view('home', [
            'setting' => Setting::first(),
            'profile' => Profile::first(),
            'articles' => Article::latest()->take(3)->get(),
            'programs' => Program::published()->latest()->take(3)->get(),
            'recruitingPrograms' => $recruitingPrograms,
            'galleries' => Gallery::latest()->take(8)->get(),
            'teams' => Team::where('is_active', true)->orderBy('sort_order')->take(4)->get(),
            'testimonials' => Testimonial::where('is_active', true)->take(6)->get(),
            'statistics' => Statistic::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }
}
