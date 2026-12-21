<?php

namespace App\Http\Controllers;

use App\Models\Interviewer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InterviewerController extends Controller
{
    public function show(Interviewer $interviewer): View
    {
        abort_unless($interviewer->is_available, 404);
        $interviewer->load('technologies');
        return view('interviewers.show', compact('interviewer'));
    }

    public function join(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'designation' => ['required', 'string', 'max:120'],
            'company' => ['nullable', 'string', 'max:120'],
            'experience_years' => ['required', 'integer', 'min:1', 'max:60'],
            'bio' => ['nullable', 'string', 'max:1000'],
        ]);
        $validated['is_available'] = false; // Admin review before publishing.
        Interviewer::create($validated);
        return back()->with('success', 'Thanks! Your interviewer application has been submitted for review.');
    }
}
