<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\Job;

class BookmarkController extends Controller
{
    public function index():View
    {
        $user = Auth::user();

        $bookmarks = $user->bookmarkedJobs()->orderBy('job_user_bookmarks.created_at','desc')->paginate(9);

        return view('bookmark.index', compact('bookmarks'));
    }

    public function store(Job $job):RedirectResponse
    {
        $user = Auth::user();

        if ($user->bookmarkedJobs()->where('job_id', $job->id)->exists()) {
            return back()->with('error', 'You have already bookmarked this job');
        }

        $user->bookmarkedJobs()->attach($job->id);

        return back()->with('success', 'Bookmarked');
    }

    public function destroy(Job $job):RedirectResponse
    {
        $user = Auth::user();

        if (!$user->bookmarkedJobs()->where('job_id', $job->id)->exists()) {
            return back()->with('error', 'You have already deleted this job');
        }

        $user->bookmarkedJobs()->detach($job->id);

        return back()->with('success', 'Unmarked');
    }
}
