<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Job;
use App\Models\Country;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $savedJobs = $user->savedJobs()
            ->with(['job' => function($q) {
                $q->with(['country', 'category']);
            }])
            ->latest()
            ->get();

        $stats = [
            'saved' => $savedJobs->where('status', 'saved')->count(),
            'applied' => $savedJobs->where('status', 'applied')->count(),
            'interview' => $savedJobs->where('status', 'interview')->count(),
            'offer' => $savedJobs->where('status', 'offer')->count(),
        ];

        return response()->json([
            'user' => $user,
            'stats' => $stats,
            'saved_jobs' => $savedJobs,
        ]);
    }

    public function stats(): JsonResponse
    {
        return response()->json([
            'total_jobs' => Job::active()->count(),
            'total_countries' => Country::where('is_active', true)->count(),
            'total_categories' => Category::where('is_active', true)->count(),
        ]);
    }
}