<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index():View
    {
        $jobs = Job::latest()->orderBy('job_listings.created_at','desc')->limit(6)->get();

        return view('pages.index')->with('jobs', $jobs);
    }
}
