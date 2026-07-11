<?php

namespace App\Http\Controllers;

use App\Models\Program;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = Program::published()
            ->withCount('applications')
            ->latest()
            ->paginate(9);

        return view('programs.index', compact('programs'));
    }

    public function show(Program $program)
    {
        $program->load(['roles', 'timelines', 'faqs']);

        $related = Program::published()
            ->where('id', '!=', $program->id)
            ->latest()
            ->take(3)
            ->get();

        return view('programs.show', compact('program', 'related'));
    }
}
