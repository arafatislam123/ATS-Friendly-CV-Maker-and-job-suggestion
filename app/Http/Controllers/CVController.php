<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AIService;
use Barryvdh\DomPDF\Facade\Pdf;

class CVController extends Controller
{
    public function generate(Request $request, AIService $ai)
    {
        $data = $request->only([
            'name',
            'target_job_title',
            'email',
            'phone',
            'location',
            'headline',
            'summary',
            'portfolio_url',
            'skills',
            'experience_years',
            'experience_details',
            'education',
            'projects',
            'certifications',
            'awards',
            'profiles',
            'interests',
            'languages',
        ]);

        $cvs = $ai->generateCVVariants($data);

        // Use target job title + skills as primary keywords for job search
        $keywords = trim(
            ($data['target_job_title'] ?? '') . ' ' . ($data['skills'] ?? '')
        );

        return view('cv.show', [
            'cvs'       => $cvs,
            'keywords'  => $keywords,
            'cvDataJson'=> json_encode($data),
        ]);
    }

    public function download(Request $request, AIService $ai)
    {
        $style   = $request->input('style', 'classic');
        $dataRaw = $request->input('data');
        $data    = json_decode($dataRaw, true) ?: [];

        if (empty($data)) {
            return redirect('/cv');
        }

        $pdf = Pdf::loadView('cv.pdf', [
            'data'  => $data,
            'style' => $style,
        ]);

        $filename = 'ats-cv-' . $style . '.pdf';

        return $pdf->download($filename);
    }
}
