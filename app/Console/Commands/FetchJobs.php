<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Job;
use App\Models\Country;
use App\Models\Category;

class FetchJobs extends Command
{
    protected $signature = 'jobs:fetch';
    protected $description = 'Fetch jobs from Arbeitnow API';

    public function handle()
    {
        $this->info('Fetching jobs from Arbeitnow API...');

        // Fetch multiple pages
     $allJobs = [];
     for ($page = 1; $page <= 5; $page++) {
    $response = Http::get('https://www.arbeitnow.com/api/job-board-api', [
        'page' => $page
    ]);
    if (!$response->successful()) break;
    $jobs = $response->json()['data'] ?? [];
    if (empty($jobs)) break;
    $allJobs = array_merge($allJobs, $jobs);
}
       $jobs = $allJobs;
       //$this->info('Total jobs from API: ' . count($jobs));

        if (!$response->successful()) {
            $this->error('Failed to fetch jobs!');
            return;
        }

        $jobs = $response->json()['data'];
        $count = 0;

        foreach ($jobs as $job) {
            // Detectează țara din tags sau locație
            $country = $this->detectCountry($job);
            $category = $this->detectCategory($job);

            if (!$country || !$category) continue;

            // Evită duplicate
            $exists = Job::where('title', $job['title'])
                        ->where('company', $job['company_name'])
                        ->exists();

            if ($exists) continue;

            Job::create([
                'country_id' => $country->id,
                'category_id' => $category->id,
                'title' => $job['title'],
                'company' => $job['company_name'],
                'city' => $job['location'] ?? 'Remote',
                'type' => $job['remote'] ? 'remote' : 'full-time',
                'experience' => 'mid',
                'salary_min' => null,
                'salary_max' => null,
                'currency' => 'EUR',
                'description' => $job['description'] ?? '',
                'requirements' => $job['description'] ?? '',
                'tech_stack' => json_encode($job['tags'] ?? []),
                'apply_url' => $job['url'],
                'is_active' => true,
                'is_featured' => false,
            ]);

            $count++;
        }

        $this->info("Fetched $count new jobs!");
    }

    private function detectCountry($job)
    {
        $location = strtolower($job['location'] ?? '');
        $description = strtolower($job['description'] ?? '');
    
        $countryMap = [
            'DE' => ['germany', 'berlin', 'munich', 'münchen', 'hamburg', 'frankfurt', 'cologne', 'köln', 'stuttgart', 'düsseldorf', 'dusseldorf'],
            'NO' => ['norway', 'oslo', 'bergen', 'stavanger'],
            'CH' => ['switzerland', 'zurich', 'zürich', 'geneva', 'bern', 'basel'],
            'NL' => ['netherlands', 'amsterdam', 'rotterdam', 'the hague', 'utrecht'],
            'SE' => ['sweden', 'stockholm', 'gothenburg', 'malmö', 'malmo'],
            'DK' => ['denmark', 'copenhagen', 'København'],
            'IE' => ['ireland', 'dublin', 'cork'],
            'FR' => ['france', 'paris', 'lyon', 'marseille'],
            'PT' => ['portugal', 'lisbon', 'lisboa', 'porto'],
            'ES' => ['spain', 'barcelona', 'madrid', 'valencia'],
            'LU' => ['luxembourg'],
        ];
    
        foreach ($countryMap as $code => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($location, $keyword)) {
                    return Country::where('code', $code)->first();
                }
            }
        }
    
        // Default to Germany if no match — most Arbeitnow jobs are from Germany
        return Country::where('code', 'DE')->first();
    }

    private function detectCategory($job)
    {
        $title = strtolower($job['title'] ?? '');
        $tags = array_map('strtolower', $job['tags'] ?? []);
        $all = $title . ' ' . implode(' ', $tags);

        $categoryMap = [
            'php' => 'php',
            'laravel' => 'laravel',
            'vue' => 'vuejs',
            'javascript' => 'javascript',
            'react' => 'react',
            'node' => 'nodejs',
            'python' => 'python',
            'devops' => 'devops',
            'mobile' => 'mobile',
            'full stack' => 'fullstack',
            'fullstack' => 'fullstack',
        ];

        foreach ($categoryMap as $keyword => $slug) {
            if (str_contains($all, $keyword)) {
                return Category::where('slug', $slug)->first();
            }
        }

        return null;
    }
}