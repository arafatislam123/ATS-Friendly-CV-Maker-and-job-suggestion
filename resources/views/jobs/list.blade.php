<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Job Suggestions from bdjobs</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 2rem;
            color: #111827;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 0.75rem;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
            padding: 1.75rem 2rem;
        }
        h1 {
            margin-top: 0;
            margin-bottom: 0.25rem;
        }
        p.subtitle {
            margin-top: 0;
            color: #6b7280;
            font-size: 0.9rem;
        }
        .job-list {
            margin-top: 1.5rem;
            list-style: none;
            padding: 0;
        }
        .job-item {
            padding: 1rem 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .job-item:last-child {
            border-bottom: none;
        }
        .job-title {
            font-weight: 600;
        }
        .job-meta {
            font-size: 0.85rem;
            color: #6b7280;
            margin-top: 0.15rem;
        }
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.15rem 0.6rem;
            border-radius: 999px;
            background: #ecfdf3;
            color: #15803d;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }
        .apply-link {
            display: inline-block;
            margin-top: 0.4rem;
            font-size: 0.85rem;
            color: #4f46e5;
            text-decoration: none;
            font-weight: 500;
        }
        .apply-link:hover {
            text-decoration: underline;
        }
        .empty {
            margin-top: 1.25rem;
            font-size: 0.9rem;
            color: #9ca3af;
        }
        .back-link {
            display: inline-block;
            margin-top: 1.5rem;
            font-size: 0.85rem;
            color: #4b5563;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="badge">bdjobs suggestions</div>
    <h1>Job Suggestions</h1>
    <p class="subtitle">
        These jobs are fetched from bdjobs based on your CV keywords. Click through to see full details and apply there.
    </p>

    @if(empty($jobs))
        <div class="empty">
            No matching jobs were found or bdjobs is temporarily unreachable. Try refining your skills or target job title and search again.
        </div>
    @else
        <ul class="job-list">
            @foreach($jobs as $job)
                <li class="job-item">
                    <div class="job-title">{{ $job['title'] ?? 'Job title not available' }}</div>
                    <div class="job-meta">
                        {{ $job['company'] ?? 'Company not specified' }}
                        @if(!empty($job['location']))
                            &middot; {{ $job['location'] }}
                        @endif
                    </div>
                    @if(!empty($job['apply_url']))
                        <a class="apply-link" href="{{ $job['apply_url'] }}" target="_blank" rel="noopener noreferrer">
                            View on bdjobs &rarr;
                        </a>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif

    <a href="/cv" class="back-link">&larr; Back to CV builder</a>
</div>
</body>
</html>

