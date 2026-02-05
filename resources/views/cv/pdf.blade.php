<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CV</title>
    <style>
        @page {
            size: A4;
            margin: 24px 32px;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", system-ui, sans-serif;
            font-size: 10.5px;
            color: #111827;
        }
        .header {
            margin-bottom: 10px;
        }
        .name {
            font-size: 18px;
            font-weight: 700;
            color: #111827;
        }
        .headline {
            font-size: 11px;
            color: #0f766e;
            margin-top: 2px;
        }
        .contact {
            font-size: 9px;
            color: #374151;
            margin-top: 4px;
        }
        .contact a {
            color: #2563eb;
            text-decoration: none;
        }
        .layout {
            width: 100%;
            margin-top: 8px;
        }
        .col-left {
            width: 33%;
            vertical-align: top;
            padding-right: 12px;
        }
        .col-right {
            width: 67%;
            vertical-align: top;
            padding-left: 12px;
            border-left: 2px solid #0f766e;
        }
        .section-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-top: 8px;
            margin-bottom: 3px;
            color: #0f766e;
        }
        .section-body {
            margin-bottom: 6px;
        }
        .body-text {
            white-space: pre-wrap;
            line-height: 1.35;
        }
    </style>
</head>
<body>
@php
    $name         = trim($data['name'] ?? '');
    $headline     = trim($data['headline'] ?? '');
    $target       = trim($data['target_job_title'] ?? '');
    $email        = trim($data['email'] ?? '');
    $phone        = trim($data['phone'] ?? '');
    $location     = trim($data['location'] ?? '');
    $portfolioUrl = trim($data['portfolio_url'] ?? '');
@endphp

<div class="header">
    <div class="name">{{ $name }}</div>
    @if($headline !== '')
        <div class="headline">{{ $headline }}</div>
    @elseif($target !== '')
        <div class="headline">{{ $target }}</div>
    @endif

    <div class="contact">
        @php $parts = array_filter([$location, $phone, $email]); @endphp
        @if(!empty($parts))
            {{ implode('  •  ', $parts) }}
        @endif
        @if($portfolioUrl !== '')
            @if(!empty($parts))
                &nbsp;•&nbsp;
            @endif
            <a href="{{ $portfolioUrl }}">{{ $portfolioUrl }}</a>
        @endif
    </div>
</div>

@php
    $skills        = trim($data['skills'] ?? '');
    $interests     = trim($data['interests'] ?? '');
    $certs         = trim($data['certifications'] ?? '');
    $awards        = trim($data['awards'] ?? '');
    $profiles      = trim($data['profiles'] ?? '');
    $summary       = trim($data['summary'] ?? '');
    $experience    = trim($data['experience_details'] ?? '');
    $education     = trim($data['education'] ?? '');
    $projects      = trim($data['projects'] ?? '');
    $languages     = trim($data['languages'] ?? '');
@endphp

<table class="layout">
    <tr>
        <td class="col-left">
            @if($skills !== '')
                <div class="section-title">Skills</div>
                <div class="section-body body-text">{{ $skills }}</div>
            @endif

            @if($interests !== '')
                <div class="section-title">Interests</div>
                <div class="section-body body-text">{{ $interests }}</div>
            @endif

            @if($certs !== '')
                <div class="section-title">Certifications</div>
                <div class="section-body body-text">{{ $certs }}</div>
            @endif

            @if($awards !== '')
                <div class="section-title">Awards</div>
                <div class="section-body body-text">{{ $awards }}</div>
            @endif

            @if($profiles !== '')
                <div class="section-title">Profiles</div>
                <div class="section-body body-text">{{ $profiles }}</div>
            @endif
        </td>
        <td class="col-right">
            @if($summary !== '')
                <div class="section-title">Summary</div>
                <div class="section-body body-text">{{ $summary }}</div>
            @endif

            @if($experience !== '')
                <div class="section-title">Experience</div>
                <div class="section-body body-text">{{ $experience }}</div>
            @endif

            @if($education !== '')
                <div class="section-title">Education</div>
                <div class="section-body body-text">{{ $education }}</div>
            @endif

            @if($projects !== '')
                <div class="section-title">Projects</div>
                <div class="section-body body-text">{{ $projects }}</div>
            @endif

            @if($languages !== '')
                <div class="section-title">Languages</div>
                <div class="section-body body-text">{{ $languages }}</div>
            @endif
        </td>
    </tr>
</table>

</body>
</html>

