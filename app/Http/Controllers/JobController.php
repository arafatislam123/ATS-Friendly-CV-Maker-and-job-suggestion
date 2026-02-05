<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AIService;

class JobController extends Controller
{
    public function suggest(Request $request, AIService $ai)
    {
        // Prefer explicit keywords from the CV form (target role + skills)
        $keywords = $request->input('keywords') ?: $request->input('cv_content', '');

        $jobs = $ai->suggestJobs($keywords);

        return view('jobs.list', compact('jobs'));
    }
}
