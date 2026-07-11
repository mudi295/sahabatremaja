<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\VolunteerApplication;
use Illuminate\Http\Request;

class VolunteerController extends Controller
{
    public function index()
    {
        $programs = Program::recruiting()
            ->withCount('applications')
            ->latest()
            ->get()
            ->filter(fn (Program $p) => $p->isRecruiting())
            ->values();

        return view('volunteers.index', compact('programs'));
    }

    public function apply(Program $program)
    {
        abort_unless($program->isRecruiting(), 404);

        $program->load('roles');

        return view('volunteers.apply', compact('program'));
    }

    public function store(Request $request, Program $program)
    {
        abort_unless($program->isRecruiting(), 404);

        $validated = $request->validate([
            'program_role_id' => ['nullable', 'exists:program_roles,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'city' => ['nullable', 'string', 'max:255'],
            'skills' => ['nullable', 'string', 'max:255'],
            'motivation' => ['nullable', 'string', 'max:2000'],
        ]);

        $validated['program_id'] = $program->id;
        $validated['status'] = 'pending';

        VolunteerApplication::create($validated);

        return redirect()
            ->route('volunteer.index')
            ->with('success', 'Pendaftaran volunteer untuk ' . $program->title . ' berhasil dikirim. Tim kami akan meninjau aplikasi Anda.');
    }
}
