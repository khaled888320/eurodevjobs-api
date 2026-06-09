<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class QuestionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Question::with('category')
            ->where('is_active', true);

        // Filter by category
        if ($request->category) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Filter by difficulty
        if ($request->difficulty) {
            $query->where('difficulty', $request->difficulty);
        }

        // Filter by type
        if ($request->type) {
            $query->where('type', $request->type);
        }

        $questions = $query->orderBy('difficulty')->get();

        return response()->json($questions);
    }

    public function show($id): JsonResponse
    {
        $question = Question::with('category')->findOrFail($id);
        return response()->json($question);
    }

    public function random(Request $request): JsonResponse
    {
        $query = Question::with('category')
            ->where('is_active', true);

        if ($request->category) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        $questions = $query->inRandomOrder()->take(10)->get();

        return response()->json($questions);
    }
}