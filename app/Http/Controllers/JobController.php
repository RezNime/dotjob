<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Redirect;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only('search', 'location', 'type');
        $jobsQuery = Job::with('company')->latest();
        $jobsQuery->when($request->input('search'), function ($query, $search) {
            $query->where('title', 'like', "%{$search}%")
                  ->orWhereHas('company', function ($query) use ($search) {
                      $query->where('name', 'like', "%{$search}%");
                  });
        });
        $jobsQuery->when($request->input('location'), function ($query, $location) {
            $query->where('location', 'like', "%{$location}%");
        });
        $jobsQuery->when($request->input('type'), function ($query, $type) {
            $query->where('type', $type);
        });
        $jobs = $jobsQuery->paginate(10)->withQueryString();
        return Inertia::render('Job/Index', [
            'jobs' => $jobs,
            'filters' => $filters,
        ]);
    }

    public function create()
    {
        return Inertia::render('Job/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'salary' => ['nullable', 'numeric', 'min:0'],
            'type' => ['required', 'in:Full-time,Part-time,Contract,Internship'],
            'description' => ['required', 'string'],
        ]);
        $request->user()->company->jobs()->create($validated);
        return Redirect::route('company.dashboard')->with('success', 'Job listing posted successfully.');
    }

    public function show(Job $job)
    {
        $job->load('company');
        $hasApplied = false;
        if (auth()->check()) {
            $hasApplied = auth()->user()->appliedJobs()->where('job_id', $job->id)->exists();
        }
        return Inertia::render('Job/Show', [
            'job' => $job,
            'hasApplied' => $hasApplied,
        ]);
    }

    public function apply(Request $request, Job $job)
    {
        if (!$job->applicants()->where('user_id', $request->user()->id)->exists()) {
            $job->applicants()->attach($request->user()->id);
        }
        return back()->with('success', 'Lamaran berhasil dikirim!');
    }
}