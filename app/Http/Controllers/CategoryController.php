<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    public function index(): JsonResponse
    {
        $categories = Category::where('is_active', true)
            ->withCount('jobs')
            ->orderBy('name')
            ->get();

        return response()->json($categories);
    }

    public function show($slug): JsonResponse
    {
        $category = Category::where('slug', $slug)
            ->with(['jobs' => function($q) {
                $q->active()->with('country')->latest()->take(10);
            }])
            ->firstOrFail();

        return response()->json($category);
    }

    public function questions($slug): JsonResponse
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $questions = $category->questions()
            ->where('is_active', true)
            ->orderBy('difficulty')
            ->get();

        return response()->json([
            'category' => $category,
            'questions' => $questions,
        ]);
    }
}