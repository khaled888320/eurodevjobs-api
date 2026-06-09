<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class JobController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Job::with(['country', 'category'])
            ->active();

        // Filter by country
        if ($request->country) {
            $query->whereHas('country', function($q) use ($request) {
                $q->where('code', $request->country);
            });
        }

        // Filter by category
        if ($request->category) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Filter by experience
        if ($request->experience) {
            $query->where('experience', $request->experience);
        }

        // Filter by type
        if ($request->type) {
            $query->where('type', $request->type);
        }

        // Search
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('company', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $jobs = $query->latest()->paginate(12);

        return response()->json($jobs);
    }

    public function show($id): JsonResponse
    {
        $job = Job::with(['country', 'category'])->findOrFail($id);
        return response()->json($job);
    }

    public function featured(): JsonResponse
    {
        $jobs = Job::with(['country', 'category'])
            ->active()
            ->featured()
            ->latest()
            ->take(6)
            ->get();

        return response()->json($jobs);
    }

    public function save(Request $request, $id): JsonResponse
    {
        $job = Job::findOrFail($id);

        $saved = $request->user()->savedJobs()->toggle($job->id);

        return response()->json([
            'message' => 'Job saved successfully',
            'saved' => count($saved['attached']) > 0
        ]);
    }
}