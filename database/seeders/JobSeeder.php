<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Job;
use App\Models\Country;
use App\Models\Category;

class JobSeeder extends Seeder
{
    public function run(): void
    {
        $ireland = Country::where('code', 'IE')->first();
        $luxembourg = Country::where('code', 'LU')->first();
        $france = Country::where('code', 'FR')->first();
        $norway = Country::where('code', 'NO')->first();
        $switzerland = Country::where('code', 'CH')->first();

        $php = Category::where('slug', 'php')->first();
        $laravel = Category::where('slug', 'laravel')->first();
        $vue = Category::where('slug', 'vuejs')->first();
        $fullstack = Category::where('slug', 'fullstack')->first();
        $js = Category::where('slug', 'javascript')->first();

        $jobs = [
            // IRELAND
            [
                'country_id' => $ireland->id,
                'category_id' => $fullstack->id,
                'title' => 'Senior Full Stack Developer',
                'company' => 'Google',
                'city' => 'Dublin',
                'type' => 'full-time',
                'experience' => 'senior',
                'salary_min' => 90000,
                'salary_max' => 130000,
                'currency' => 'EUR',
                'description' => 'Google Dublin is looking for a Senior Full Stack Developer to join their engineering team. You will work on large-scale web applications used by billions of users worldwide.',
                'requirements' => '5+ years experience. JavaScript, Vue.js or React, Node.js, Cloud. Strong CS fundamentals.',
                'tech_stack' => json_encode(['JavaScript', 'Vue.js', 'Node.js', 'GCP', 'Docker']),
                'apply_url' => 'https://careers.google.com',
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'country_id' => $ireland->id,
                'category_id' => $php->id,
                'title' => 'PHP Backend Developer',
                'company' => 'Stripe',
                'city' => 'Dublin',
                'type' => 'full-time',
                'experience' => 'mid',
                'salary_min' => 70000,
                'salary_max' => 100000,
                'currency' => 'EUR',
                'description' => 'Stripe is hiring a PHP Backend Developer to work on payment infrastructure used by millions of businesses.',
                'requirements' => '3+ years PHP experience. Laravel, MySQL, REST API, Security knowledge.',
                'tech_stack' => json_encode(['PHP', 'Laravel', 'MySQL', 'Redis', 'Docker']),
                'apply_url' => 'https://stripe.com/jobs',
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'country_id' => $ireland->id,
                'category_id' => $vue->id,
                'title' => 'Vue.js Frontend Developer',
                'company' => 'HubSpot',
                'city' => 'Dublin',
                'type' => 'full-time',
                'experience' => 'mid',
                'salary_min' => 65000,
                'salary_max' => 90000,
                'currency' => 'EUR',
                'description' => 'HubSpot Dublin is looking for a Vue.js Frontend Developer to work on their CRM platform.',
                'requirements' => '3+ years Vue.js. Pinia, Vue Router, TypeScript, REST API.',
                'tech_stack' => json_encode(['Vue 3', 'TypeScript', 'Pinia', 'REST API']),
                'apply_url' => 'https://www.hubspot.com/careers',
                'is_active' => true,
                'is_featured' => false,
            ],

            // LUXEMBOURG
            [
                'country_id' => $luxembourg->id,
                'category_id' => $fullstack->id,
                'title' => 'Senior Full Stack Developer',
                'company' => 'European Commission',
                'city' => 'Luxembourg City',
                'type' => 'full-time',
                'experience' => 'senior',
                'salary_min' => 85000,
                'salary_max' => 120000,
                'currency' => 'EUR',
                'description' => 'European Commission is looking for a Senior Full Stack Developer for digital transformation projects across EU institutions.',
                'requirements' => '5+ years. PHP, Laravel, Vue.js, Security knowledge. French or English.',
                'tech_stack' => json_encode(['PHP', 'Laravel', 'Vue.js', 'PostgreSQL', 'Docker']),
                'apply_url' => 'https://epso.europa.eu',
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'country_id' => $luxembourg->id,
                'category_id' => $laravel->id,
                'title' => 'Laravel Developer',
                'company' => 'Luxembourg Stock Exchange',
                'city' => 'Luxembourg City',
                'type' => 'full-time',
                'experience' => 'mid',
                'salary_min' => 70000,
                'salary_max' => 95000,
                'currency' => 'EUR',
                'description' => 'Luxembourg Stock Exchange is looking for a Laravel Developer to work on financial data platforms.',
                'requirements' => '3+ years Laravel. PHP, MySQL, REST API, Security.',
                'tech_stack' => json_encode(['Laravel', 'PHP', 'MySQL', 'REST API', 'Vue.js']),
                'apply_url' => 'https://www.bourse.lu/careers',
                'is_active' => true,
                'is_featured' => false,
            ],

            // FRANCE
            [
                'country_id' => $france->id,
                'category_id' => $fullstack->id,
                'title' => 'Full Stack Developer',
                'company' => 'BlaBlaCar',
                'city' => 'Paris',
                'type' => 'full-time',
                'experience' => 'mid',
                'salary_min' => 55000,
                'salary_max' => 80000,
                'currency' => 'EUR',
                'description' => 'BlaBlaCar is looking for a Full Stack Developer to work on their carpooling platform used by 100M+ users.',
                'requirements' => '3+ years. PHP, Laravel, Vue.js, MySQL. English or French.',
                'tech_stack' => json_encode(['PHP', 'Laravel', 'Vue.js', 'MySQL', 'Docker']),
                'apply_url' => 'https://careers.blablacar.com',
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'country_id' => $france->id,
                'category_id' => $vue->id,
                'title' => 'Senior Vue.js Developer',
                'company' => 'OVHcloud',
                'city' => 'Paris',
                'type' => 'full-time',
                'experience' => 'senior',
                'salary_min' => 65000,
                'salary_max' => 90000,
                'currency' => 'EUR',
                'description' => 'OVHcloud is looking for a Senior Vue.js Developer to work on their cloud management platform.',
                'requirements' => '5+ years Vue.js. Pinia, TypeScript, REST API, Performance optimization.',
                'tech_stack' => json_encode(['Vue 3', 'TypeScript', 'Pinia', 'Node.js', 'Docker']),
                'apply_url' => 'https://careers.ovhcloud.com',
                'is_active' => true,
                'is_featured' => false,
            ],
            [
                'country_id' => $france->id,
                'category_id' => $php->id,
                'title' => 'PHP Developer',
                'company' => 'Deezer',
                'city' => 'Paris',
                'type' => 'full-time',
                'experience' => 'mid',
                'salary_min' => 50000,
                'salary_max' => 75000,
                'currency' => 'EUR',
                'description' => 'Deezer is looking for a PHP Developer to work on their music streaming platform backend.',
                'requirements' => '3+ years PHP. Symfony or Laravel, MySQL, Redis, REST API.',
                'tech_stack' => json_encode(['PHP', 'Symfony', 'MySQL', 'Redis', 'RabbitMQ']),
                'apply_url' => 'https://www.deezer.com/en/company/jobs',
                'is_active' => true,
                'is_featured' => false,
            ],

            // NORWAY
            [
                'country_id' => $norway->id,
                'category_id' => $vue->id,
                'title' => 'Senior Vue.js Developer',
                'company' => 'Telenor',
                'city' => 'Oslo',
                'type' => 'full-time',
                'experience' => 'senior',
                'salary_min' => 800000,
                'salary_max' => 1100000,
                'currency' => 'NOK',
                'description' => 'Telenor is looking for a Senior Vue.js Developer to work on digital products used by millions of customers.',
                'requirements' => '5+ years Vue.js. TypeScript, Pinia, REST API. Norwegian or English.',
                'tech_stack' => json_encode(['Vue 3', 'TypeScript', 'Pinia', 'Laravel', 'MySQL']),
                'apply_url' => 'https://www.telenor.no/careers',
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'country_id' => $norway->id,
                'category_id' => $fullstack->id,
                'title' => 'Full Stack Developer',
                'company' => 'Equinor',
                'city' => 'Stavanger',
                'type' => 'full-time',
                'experience' => 'mid',
                'salary_min' => 700000,
                'salary_max' => 950000,
                'currency' => 'NOK',
                'description' => 'Equinor is looking for a Full Stack Developer to build digital solutions for the energy sector.',
                'requirements' => '3+ years. PHP, Laravel, Vue.js, Docker. English required.',
                'tech_stack' => json_encode(['PHP', 'Laravel', 'Vue.js', 'Docker', 'PostgreSQL']),
                'apply_url' => 'https://www.equinor.com/careers',
                'is_active' => true,
                'is_featured' => false,
            ],

            // SWITZERLAND
            [
                'country_id' => $switzerland->id,
                'category_id' => $fullstack->id,
                'title' => 'Senior Full Stack Developer',
                'company' => 'UBS',
                'city' => 'Zurich',
                'type' => 'full-time',
                'experience' => 'senior',
                'salary_min' => 120000,
                'salary_max' => 160000,
                'currency' => 'CHF',
                'description' => 'UBS is looking for a Senior Full Stack Developer to work on banking applications used by millions.',
                'requirements' => '5+ years. PHP, Laravel, Vue.js, Security knowledge. English required.',
                'tech_stack' => json_encode(['PHP', 'Laravel', 'Vue.js', 'MySQL', 'Docker']),
                'apply_url' => 'https://www.ubs.com/careers',
                'is_active' => true,
                'is_featured' => true,
            ],
        ];

        foreach ($jobs as $job) {
            Job::create($job);
        }

        $this->command->info('✅ Jobs seeded successfully!');
    }
}