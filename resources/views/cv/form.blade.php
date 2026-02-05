<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ATS-Friendly CV Builder</title>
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
            padding: 2rem 2.5rem;
        }
        h1 {
            font-size: 1.75rem;
            margin-bottom: 0.5rem;
        }
        p.subtitle {
            margin-top: 0;
            color: #6b7280;
            font-size: 0.95rem;
        }
        form {
            margin-top: 1.5rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 1.25rem 1.5rem;
        }
        .full-width {
            grid-column: 1 / -1;
        }
        label {
            display: block;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0.3rem;
        }
        input[type="text"],
        input[type="email"],
        input[type="tel"],
        textarea {
            width: 100%;
            border-radius: 0.5rem;
            border: 1px solid #d1d5db;
            padding: 0.6rem 0.75rem;
            font-size: 0.9rem;
            font-family: inherit;
            resize: vertical;
            min-height: 2.4rem;
        }
        textarea {
            min-height: 120px;
        }
        small {
            display: block;
            margin-top: 0.15rem;
            font-size: 0.8rem;
            color: #9ca3af;
        }
        .actions {
            grid-column: 1 / -1;
            display: flex;
            justify-content: flex-end;
            margin-top: 0.5rem;
        }
        button {
            background: #4f46e5;
            color: white;
            border: none;
            border-radius: 999px;
            padding: 0.65rem 1.5rem;
            font-size: 0.95rem;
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
        .section-heading {
            font-size: 0.8rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #9ca3af;
            font-weight: 600;
            margin-bottom: 0.2rem;
        }
        @media (max-width: 640px) {
            body {
                padding: 1rem;
            }
            .container {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <h1>ATS-Friendly CV Builder</h1>
    <p class="subtitle">
        Fill in your professional details and we’ll generate a clean, ATS-optimized CV text you can use for online applications.
    </p>

    <form method="POST" action="{{ route('cv.generate') }}">
        @csrf

        <div class="full-width">
            <div class="section-heading">Personal Info</div>
        </div>

        <div>
            <label for="name">Full Name</label>
            <input id="name" name="name" type="text" required>
            <small>Use your legal name as it appears on official documents.</small>
        </div>

        <div>
            <label for="target_job_title">Target Job Title</label>
            <input id="target_job_title" name="target_job_title" type="text" placeholder="e.g. Laravel Developer, Frontend Engineer" required>
            <small>This helps tailor your CV and job suggestions.</small>
        </div>

        <div>
            <label for="email">Email</label>
            <input id="email" name="email" type="email" required>
        </div>

        <div>
            <label for="phone">Phone</label>
            <input id="phone" name="phone" type="tel">
        </div>

        <div class="full-width">
            <label for="location">Location (City, Country)</label>
            <input id="location" name="location" type="text" placeholder="Dhaka, Bangladesh">
        </div>

        <div class="full-width">
            <div class="section-heading">Profile</div>
        </div>

        <div class="full-width">
            <label for="headline">Headline / Tagline</label>
            <input id="headline" name="headline" type="text" placeholder="2x ICPC Dhaka Regionalist and DSA Instructor with strong CS fundamentals.">
        </div>

        <div class="full-width">
            <label for="summary">Professional Summary</label>
            <textarea id="summary" name="summary" placeholder="2–4 lines summarizing your experience, domain, and key strengths."></textarea>
        </div>

        <div class="full-width">
            <label for="portfolio_url">Portfolio / Website (optional)</label>
            <input id="portfolio_url" name="portfolio_url" type="text" placeholder="https://yourname.github.io/portfolio/">
        </div>

        <div class="full-width">
            <div class="section-heading">Skills & Experience</div>
        </div>

        <div>
            <label for="skills">Key Skills (comma-separated)</label>
            <textarea id="skills" name="skills" placeholder="Laravel, PHP, MySQL, REST APIs, Vue.js, HTML, CSS"></textarea>
            <small>Use keywords that match job descriptions on bdjobs and other platforms.</small>
        </div>

        <div>
            <label for="experience_years">Total Experience (years)</label>
            <input id="experience_years" name="experience_years" type="text" placeholder="e.g. 3">
        </div>

        <div class="full-width">
            <label for="experience_details">Experience Details</label>
            <textarea id="experience_details" name="experience_details" placeholder="- Job Title | Company | Dates&#10;- Measurable achievement or responsibility&#10;- Another bullet with technologies and impact"></textarea>
        </div>

        <div class="full-width">
            <div class="section-heading">Education & Extras</div>
        </div>

        <div class="full-width">
            <label for="education">Education</label>
            <textarea id="education" name="education" placeholder="- Degree | Institution | Year&#10;- Relevant coursework or honors"></textarea>
        </div>

        <div class="full-width">
            <label for="projects">Projects</label>
            <textarea id="projects" name="projects" placeholder="- Project name | Tech stack&#10;- Short description with your impact"></textarea>
        </div>

        <div class="full-width">
            <label for="certifications">Certifications</label>
            <textarea id="certifications" name="certifications" placeholder="- Certification | Issuer | Year&#10>- Include links if available"></textarea>
        </div>

        <div class="full-width">
            <label for="awards">Awards (optional)</label>
            <textarea id="awards" name="awards" placeholder="- Award title&#10;- Link (if any)"></textarea>
        </div>

        <div class="full-width">
            <label for="profiles">Profiles (optional)</label>
            <textarea id="profiles" name="profiles" placeholder="GitHub: username&#10;LeetCode: username&#10;LinkedIn: profile URL"></textarea>
        </div>

        <div class="full-width">
            <label for="interests">Interests (optional)</label>
            <textarea id="interests" name="interests" placeholder="Problem solving, Competitive programming, Web development"></textarea>
        </div>

        <div class="full-width">
            <label for="languages">Languages (optional)</label>
            <textarea id="languages" name="languages" placeholder="Bangla (Native), English (Professional)"></textarea>
        </div>

        <div class="actions">
            <button type="submit">Generate ATS CV &amp; Get Jobs</button>
        </div>
    </form>
</div>
</body>
</html>

