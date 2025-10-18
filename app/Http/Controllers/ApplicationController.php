<?php
namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function apply(Job $job)
    {
        return view('applications.apply', compact('job'));
    }

    public function store(Request $request, Job $job)
    {
        $request->validate([
            'cover_letter' => 'required',
            'cv' => 'nullable|mimes:pdf,doc,docx|max:2048'
        ]);

        $cvPath = $request->file('cv') ? $request->file('cv')->store('cvs', 'public') : null;

        Application::create([
            'job_id' => $job->id,
            'user_id' => Auth::id(),
            'cover_letter' => $request->cover_letter,
            'cv' => $cvPath,
        ]);

        return redirect()->route('jobs.index')->with('success', 'Application submitted successfully!');
    }
}
