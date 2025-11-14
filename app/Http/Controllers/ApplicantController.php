<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\Job;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Mail\JobApplied;
use Illuminate\Support\Facades\Mail;

class ApplicantController extends Controller
{
    public function store(Request $request, Job $job): RedirectResponse
    {
        $existing_application= Applicant::where('job_id',$job->id)->where('user_id',auth()->id())->exists();
        if($existing_application){
            return redirect()->back()->with('error','You have already applied for this job');
        }

        $validated = $request->validate([
            'full_name' => 'required|string',
            'contact_email' => 'required|string|email',
            'contact_phone' => 'string',
            'location' => 'string',
            'message' => 'string',
            'resume' => 'required|file|mimes:pdf|max:2048',
        ]);

        if($request->hasFile('resume')){
            $path = $request->file('resume')->store('resumes', 'public');
            $validated['resume_path'] = $path;
        }

        $application = new Applicant($validated);

        $application->job_id = $job->id;
        $application->user_id = auth()->id();
        $application->save();

        //Mail::to($job->user->email)->send(new JobApplied($application,$job));

        return redirect()->back()->with('success', 'Your application has been submitted!');
    }

    public function destroy(string $id): RedirectResponse
    {
        $applicant = Applicant::findOrFail($id);
        $applicant->delete();
        return redirect()->route('dashboard')->with('success', 'Applicant has been removed!');
    }
}
