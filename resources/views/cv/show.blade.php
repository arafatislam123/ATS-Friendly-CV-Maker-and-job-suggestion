<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Generated CV</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 2rem;
            color: #111827;
        }
        .layout {
            max-width: 1100px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(0, 1.2fr);
            gap: 1.5rem;
        }
        .card {
            background: #ffffff;
            border-radius: 0.75rem;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
            padding: 1.5rem 1.75rem;
        }
        h2 {
            margin-top: 0;
            margin-bottom: 0.75rem;
        }
        pre {
            white-space: pre-wrap;
            word-wrap: break-word;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
            font-size: 0.9rem;
        }
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.15rem 0.6rem;
            border-radius: 999px;
            background: #eef2ff;
            color: #4338ca;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }
        .jobs-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.75rem;
        }
        .jobs-empty {
            font-size: 0.9rem;
            color: #9ca3af;
        }
        .keywords {
            font-size: 0.75rem;
            color: #6b7280;
            margin-top: 0.25rem;
        }
        button {
            background: #4f46e5;
            color: white;
            border: none;
            border-radius: 999px;
            padding: 0.5rem 1.25rem;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.3);
            transition: background 0.15s ease, box-shadow 0.15s ease, transform 0.05s ease;
        }
        button:hover {
            background: #4338ca;
            box-shadow: 0 14px 30px rgba(79, 70, 229, 0.4);
            transform: translateY(-1px);
        }
        button:active {
            transform: translateY(0);
            box-shadow: 0 6px 14px rgba(79, 70, 229, 0.35);
        }
        @media (max-width: 900px) {
            body {
                padding: 1rem;
            }
            .layout {
                grid-template-columns: minmax(0, 1fr);
            }
        }
    </style>
</head>
<body>
<div class="layout">
    <div class="card">
        <div class="badge">ATS-READY TEXT CV</div>
        <h2>Generated CV Variants (PDF-ready)</h2>

        @foreach($cvs as $index => $cv)
            <div style="margin-top:1.25rem; border-top:1px solid #e5e7eb; padding-top:1rem;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.5rem;">
                    <div style="font-weight:600; font-size:0.95rem;">
                        {{ $cv['label'] ?? ('Variant '.($index+1)) }}
                    </div>
                    <form method="POST" action="{{ route('cv.download') }}">
                        @csrf
                        <input type="hidden" name="style" value="{{ $cv['key'] ?? ('v'.$index) }}">
                        <input type="hidden" name="data" value="{{ $cvDataJson }}">
                        <button type="submit">Download PDF</button>
                    </form>
                </div>
                <pre style="max-height:260px; overflow:auto; border-radius:0.5rem; background:#f9fafb; padding:0.75rem 0.9rem;">
{{ $cv['content'] }}
                </pre>
            </div>
        @endforeach
    </div>

    <div class="card">
        <div class="jobs-header">
            <div>
                <div class="badge">BDJOBS MATCH</div>
                <h2>Suggest Jobs</h2>
                @if(!empty($keywords))
                    <div class="keywords">Using keywords: {{ $keywords }}</div>
                @endif
            </div>
        </div>
        <p style="font-size:0.9rem; color:#6b7280; margin-top:0;">
            Get job suggestions from bdjobs based on your target role and skills.
        </p>

        <form method="POST" action="{{ route('jobs.suggest') }}" style="margin-top:1rem;">
            @csrf
            <input type="hidden" name="cv_content" value="{{ $cvs[0]['content'] ?? '' }}">
            <input type="hidden" name="keywords" value="{{ $keywords }}">
            <button type="submit">Find Matching Jobs</button>
        </form>
    </div>
</div>
</body>
</html>

