<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AIService
{
    /**
     * Generate an ATS-friendly CV as plain text.
     *
     * @param  array<string, mixed>  $data
     */
    public function generateCV(array $data): string
    {
        $name             = trim($data['name']             ?? '');
        $targetJobTitle   = trim($data['target_job_title'] ?? '');
        $email            = trim($data['email']            ?? '');
        $phone            = trim($data['phone']            ?? '');
        $location         = trim($data['location']         ?? '');
        $headline         = trim($data['headline']         ?? '');
        $portfolioUrl     = trim($data['portfolio_url']    ?? '');
        $summary          = trim($data['summary']          ?? '');
        $skills           = trim($data['skills']           ?? '');
        $experienceYears  = trim($data['experience_years'] ?? '');
        $experience       = trim($data['experience_details'] ?? '');
        $education        = trim($data['education']        ?? '');
        $projects         = trim($data['projects']         ?? '');
        $certifications   = trim($data['certifications']   ?? '');
        $awards           = trim($data['awards']           ?? '');
        $profiles         = trim($data['profiles']         ?? '');
        $interests        = trim($data['interests']        ?? '');
        $languages        = trim($data['languages']        ?? '');

        $lines = [];

        if ($name !== '') {
            $lines[] = $name;
        }
        if ($headline !== '') {
            $lines[] = $headline;
        } elseif ($targetJobTitle !== '') {
            $lines[] = $targetJobTitle;
        }

        $contactParts = array_filter([$location, $phone, $email]);
        if (! empty($contactParts)) {
            $lines[] = implode(' | ', $contactParts);
        }

        if ($portfolioUrl !== '') {
            $lines[] = $portfolioUrl;
        }

        if (! empty($lines)) {
            $lines[] = '';
        }

        // Match the reference style: Skills, Interests, Certifications, Awards, Profiles, Summary, Experience, Education, Projects
        if ($skills !== '') {
            $lines[] = 'Skills';
            $lines[] = $skills;
            $lines[] = '';
        }

        if ($interests !== '') {
            $lines[] = 'Interests';
            $lines[] = $interests;
            $lines[] = '';
        }

        if ($certifications !== '') {
            $lines[] = 'Certifications';
            $lines[] = $certifications;
            $lines[] = '';
        }

        if ($awards !== '') {
            $lines[] = 'Awards';
            $lines[] = $awards;
            $lines[] = '';
        }

        if ($profiles !== '') {
            $lines[] = 'Profiles';
            $lines[] = $profiles;
            $lines[] = '';
        }

        if ($summary !== '') {
            $lines[] = 'Summary';
            $lines[] = $summary;
            $lines[] = '';
        }

        if ($experience !== '') {
            $lines[] = 'Experience';
            $lines[] = $experience;
            $lines[] = '';
        }

        if ($education !== '') {
            $lines[] = 'Education';
            $lines[] = $education;
            $lines[] = '';
        }

        if ($projects !== '') {
            $lines[] = 'Projects';
            $lines[] = $projects;
            $lines[] = '';
        }

        if ($languages !== '') {
            $lines[] = 'Languages';
            $lines[] = $languages;
            $lines[] = '';
        }

        return rtrim(implode(PHP_EOL, $lines)) . PHP_EOL;
    }

    /**
     * Generate multiple ATS-friendly CV variants with different section orderings.
     *
     * @param  array<string, mixed>  $data
     * @return array<int, array<string, string>>
     */
    public function generateCVVariants(array $data): array
    {
        $variants = [];

        // Variant 1: Classic (summary, skills, experience, education, projects)
        $variants[] = [
            'key'     => 'classic',
            'label'   => 'Classic (Summary → Skills → Experience)',
            'content' => $this->generateCV($data),
        ];

        // Variant 2: Skills-first (skills before summary)
        $skillsFirst = $data;
        $skillsFirst['summary'] = $data['summary'] ?? '';
        // We rebuild manually with skills immediately after header
        $skillsFirstContent = $this->generateSkillsFirstCv($skillsFirst);

        $variants[] = [
            'key'     => 'skills_first',
            'label'   => 'Skills-first (Skills → Experience)',
            'content' => $skillsFirstContent,
        ];

        // Variant 3: Project-focused
        $projectFocused = $data;
        $projectFocusedContent = $this->generateProjectFocusedCv($projectFocused);

        $variants[] = [
            'key'     => 'projects',
            'label'   => 'Project-focused (Projects highlighted)',
            'content' => $projectFocusedContent,
        ];

        return $variants;
    }

    protected function generateSkillsFirstCv(array $data): string
    {
        // Reuse header fields from generateCV, but change section order
        $name             = trim($data['name']             ?? '');
        $targetJobTitle   = trim($data['target_job_title'] ?? '');
        $email            = trim($data['email']            ?? '');
        $phone            = trim($data['phone']            ?? '');
        $location         = trim($data['location']         ?? '');
        $headline         = trim($data['headline']         ?? '');
        $portfolioUrl     = trim($data['portfolio_url']    ?? '');
        $summary          = trim($data['summary']          ?? '');
        $skills           = trim($data['skills']           ?? '');
        $experienceYears  = trim($data['experience_years'] ?? '');
        $experience       = trim($data['experience_details'] ?? '');
        $education        = trim($data['education']        ?? '');
        $projects         = trim($data['projects']         ?? '');
        $certifications   = trim($data['certifications']   ?? '');
        $awards           = trim($data['awards']           ?? '');
        $profiles         = trim($data['profiles']         ?? '');
        $interests        = trim($data['interests']        ?? '');
        $languages        = trim($data['languages']        ?? '');

        $lines = [];

        if ($name !== '') {
            $lines[] = $name;
        }
        if ($headline !== '') {
            $lines[] = $headline;
        } elseif ($targetJobTitle !== '') {
            $lines[] = $targetJobTitle;
        }

        $contactParts = array_filter([$location, $phone, $email]);
        if (! empty($contactParts)) {
            $lines[] = implode(' | ', $contactParts);
        }

        if ($portfolioUrl !== '') {
            $lines[] = $portfolioUrl;
        }

        if (! empty($lines)) {
            $lines[] = '';
        }

        if ($skills !== '') {
            $lines[] = 'Skills';
            $lines[] = $skills;
            $lines[] = '';
        }

        if ($interests !== '') {
            $lines[] = 'Interests';
            $lines[] = $interests;
            $lines[] = '';
        }

        if ($certifications !== '') {
            $lines[] = 'Certifications';
            $lines[] = $certifications;
            $lines[] = '';
        }

        if ($awards !== '') {
            $lines[] = 'Awards';
            $lines[] = $awards;
            $lines[] = '';
        }

        if ($profiles !== '') {
            $lines[] = 'Profiles';
            $lines[] = $profiles;
            $lines[] = '';
        }

        if ($summary !== '') {
            $lines[] = 'Summary';
            $lines[] = $summary;
            $lines[] = '';
        }

        // Skills-first: keep skills high but otherwise similar order
        if ($experience !== '') {
            $lines[] = 'Experience';
            $lines[] = $experience;
            $lines[] = '';
        }

        if ($education !== '') {
            $lines[] = 'Education';
            $lines[] = $education;
            $lines[] = '';
        }

        if ($projects !== '') {
            $lines[] = 'Projects';
            $lines[] = $projects;
            $lines[] = '';
        }

        if ($languages !== '') {
            $lines[] = 'Languages';
            $lines[] = $languages;
            $lines[] = '';
        }

        return rtrim(implode(PHP_EOL, $lines)) . PHP_EOL;
    }

    protected function generateProjectFocusedCv(array $data): string
    {
        $name             = trim($data['name']             ?? '');
        $targetJobTitle   = trim($data['target_job_title'] ?? '');
        $email            = trim($data['email']            ?? '');
        $phone            = trim($data['phone']            ?? '');
        $location         = trim($data['location']         ?? '');
        $headline         = trim($data['headline']         ?? '');
        $portfolioUrl     = trim($data['portfolio_url']    ?? '');
        $summary          = trim($data['summary']          ?? '');
        $skills           = trim($data['skills']           ?? '');
        $experienceYears  = trim($data['experience_years'] ?? '');
        $experience       = trim($data['experience_details'] ?? '');
        $education        = trim($data['education']        ?? '');
        $projects         = trim($data['projects']         ?? '');
        $certifications   = trim($data['certifications']   ?? '');
        $awards           = trim($data['awards']           ?? '');
        $profiles         = trim($data['profiles']         ?? '');
        $interests        = trim($data['interests']        ?? '');
        $languages        = trim($data['languages']        ?? '');

        $lines = [];

        if ($name !== '') {
            $lines[] = $name;
        }
        if ($headline !== '') {
            $lines[] = $headline;
        } elseif ($targetJobTitle !== '') {
            $lines[] = $targetJobTitle;
        }

        $contactParts = array_filter([$location, $phone, $email]);
        if (! empty($contactParts)) {
            $lines[] = implode(' | ', $contactParts);
        }

        if ($portfolioUrl !== '') {
            $lines[] = $portfolioUrl;
        }

        if (! empty($lines)) {
            $lines[] = '';
        }

        if ($projects !== '') {
            $lines[] = 'Projects';
            $lines[] = $projects;
            $lines[] = '';
        }

        if ($skills !== '') {
            $lines[] = 'Skills';
            $lines[] = $skills;
            $lines[] = '';
        }

        if ($interests !== '') {
            $lines[] = 'Interests';
            $lines[] = $interests;
            $lines[] = '';
        }

        if ($certifications !== '') {
            $lines[] = 'Certifications';
            $lines[] = $certifications;
            $lines[] = '';
        }

        if ($awards !== '') {
            $lines[] = 'Awards';
            $lines[] = $awards;
            $lines[] = '';
        }

        if ($profiles !== '') {
            $lines[] = 'Profiles';
            $lines[] = $profiles;
            $lines[] = '';
        }

        if ($summary !== '') {
            $lines[] = 'Summary';
            $lines[] = $summary;
            $lines[] = '';
        }

        if ($experience !== '') {
            $lines[] = 'Experience';
            $lines[] = $experience;
            $lines[] = '';
        }

        if ($education !== '') {
            $lines[] = 'Education';
            $lines[] = $education;
            $lines[] = '';
        }

        if ($languages !== '') {
            $lines[] = 'Languages';
            $lines[] = $languages;
            $lines[] = '';
        }

        return rtrim(implode(PHP_EOL, $lines)) . PHP_EOL;
    }

    /**
     * Fetch matching jobs from bdjobs and filter by the given keywords.
     *
     * @return array<int, array<string, string>>
     */
    public function suggestJobs(string $keywords): array
    {
        $trimmed = trim($keywords);

        if ($trimmed === '') {
            return [];
        }

        $queryUrl = 'https://jobs.bdjobs.com/jobsearch.asp';

        try {
            /** @var \Illuminate\Http\Client\Response $response */
            $response = Http::timeout(8)->get($queryUrl, [
                'Keywrd' => $trimmed,
            ]);
        } catch (\Throwable $e) {
            return [];
        }

        if (! $response->ok()) {
            return [];
        }

        $html = $response->body();

        $jobs = $this->parseBdjobsHtml($html);

        // Filter by keyword tokens in title/company/description.
        $tokens = $this->keywordTokens($trimmed);

        if (empty($tokens)) {
            return $jobs;
        }

        $filtered = [];
        foreach ($jobs as $job) {
            $haystack = strtolower(
                ($job['title'] ?? '') . ' ' .
                ($job['company'] ?? '') . ' ' .
                ($job['description'] ?? '')
            );

            foreach ($tokens as $token) {
                if (str_contains($haystack, $token)) {
                    $filtered[] = $job;
                    break;
                }
            }
        }

        return $filtered;
    }

    /**
     * Parse bdjobs HTML and extract basic job information.
     *
     * @return array<int, array<string, string>>
     */
    protected function parseBdjobsHtml(string $html): array
    {
        $results = [];

        $internalErrors = libxml_use_internal_errors(true);

        $dom = new \DOMDocument();
        $loaded = $dom->loadHTML($html);

        libxml_clear_errors();
        libxml_use_internal_errors($internalErrors);

        if (! $loaded) {
            return $results;
        }

        $xpath = new \DOMXPath($dom);

        // Try a few possible job card containers.
        $cards = $xpath->query(
            "//*[@class and (contains(@class, 'job-card') or contains(@class, 'job-seeker') or contains(@class, 'job-list') or contains(@class, 'norm-jobs'))]"
        );

        if ($cards === false || $cards->length === 0) {
            // Fallback: look for links that look like job titles.
            $cards = $xpath->query("//a[contains(@class, 'job-title') or contains(@href, 'jobdetails')]");
        }

        foreach ($cards as $node) {
            if (! $node instanceof \DOMElement) {
                continue;
            }

            // If this is a link, treat its parent block as the card.
            $card = $node;
            if ($node->tagName === 'a' && $node->parentNode instanceof \DOMElement) {
                $card = $node->parentNode;
            }

            $titleNode = $xpath->query(".//a[contains(@class, 'job-title') or contains(@href, 'jobdetails')]", $card)->item(0)
                ?: ($card->tagName === 'a' ? $card : null);

            if (! $titleNode instanceof \DOMElement) {
                continue;
            }

            $title = trim($titleNode->textContent);
            if ($title === '') {
                continue;
            }

            $href = $titleNode->getAttribute('href') ?: '';
            if ($href !== '' && ! Str::startsWith($href, 'http')) {
                $href = 'https://jobs.bdjobs.com/' . ltrim($href, '/');
            }

            // Company and location heuristics.
            $company = '';
            $location = '';
            $description = '';

            $companyNode = $xpath->query(".//*[contains(@class, 'comp-name') or contains(@class, 'company-name')]", $card)->item(0);
            if ($companyNode instanceof \DOMElement) {
                $company = trim($companyNode->textContent);
            }

            $locNode = $xpath->query(".//*[contains(@class, 'loc') or contains(@class, 'location')]", $card)->item(0);
            if ($locNode instanceof \DOMElement) {
                $location = trim($locNode->textContent);
            }

            $descNode = $xpath->query(".//*[contains(@class, 'job-des') or contains(@class, 'job-desc')]", $card)->item(0);
            if ($descNode instanceof \DOMElement) {
                $description = trim($descNode->textContent);
            }

            $results[] = [
                'title'       => $title,
                'company'     => $company,
                'location'    => $location,
                'source'      => 'bdjobs.com',
                'apply_url'   => $href,
                'description' => $description,
            ];

            if (count($results) >= 20) {
                break;
            }
        }

        return $results;
    }

    /**
     * Turn keyword string into useful lowercase tokens.
     *
     * @return array<int, string>
     */
    protected function keywordTokens(string $keywords): array
    {
        $parts = preg_split('/[,\s]+/', strtolower($keywords)) ?: [];

        $tokens = [];
        foreach ($parts as $part) {
            $part = trim($part);
            if ($part === '' || strlen($part) < 3) {
                continue;
            }
            $tokens[] = $part;
        }

        return array_values(array_unique($tokens));
    }
}
