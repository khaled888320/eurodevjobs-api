<?php

namespace App\Http\Controllers;

use App\Models\Country;
use Illuminate\Http\JsonResponse;

class CountryController extends Controller
{
    public function index(): JsonResponse
    {
        $countries = Country::where('is_active', true)
            ->withCount('jobs')
            ->orderBy('name')
            ->get();

        return response()->json($countries);
    }

    public function show($code): JsonResponse
    {
        $country = Country::where('code', $code)
            ->with(['jobs' => function($q) {
                $q->active()->with('category')->latest()->take(10);
            }])
            ->firstOrFail();

        return response()->json($country);
    }
}