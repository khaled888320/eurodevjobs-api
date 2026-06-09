<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Country;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        $countries = [
            [
                'name' => 'Norway',
                'code' => 'NO',
                'flag' => '🇳🇴',
                'currency' => 'NOK',
                'language' => 'Norwegian',
                'avg_salary_min' => 60000,
                'avg_salary_max' => 120000,
                'visa_required' => false,
                'work_permit_info' => 'EU citizens can work freely. Non-EU need work permit.',
                'is_active' => true,
            ],
            [
                'name' => 'Switzerland',
                'code' => 'CH',
                'flag' => '🇨🇭',
                'currency' => 'CHF',
                'language' => 'German, French, Italian',
                'avg_salary_min' => 80000,
                'avg_salary_max' => 150000,
                'visa_required' => true,
                'work_permit_info' => 'Work permit required for non-EU citizens.',
                'is_active' => true,
            ],
            [
                'name' => 'Germany',
                'code' => 'DE',
                'flag' => '🇩🇪',
                'currency' => 'EUR',
                'language' => 'German',
                'avg_salary_min' => 50000,
                'avg_salary_max' => 100000,
                'visa_required' => false,
                'work_permit_info' => 'EU citizens can work freely.',
                'is_active' => true,
            ],
            [
                'name' => 'Netherlands',
                'code' => 'NL',
                'flag' => '🇳🇱',
                'currency' => 'EUR',
                'language' => 'Dutch',
                'avg_salary_min' => 45000,
                'avg_salary_max' => 95000,
                'visa_required' => false,
                'work_permit_info' => 'EU citizens can work freely. 30% tax ruling for expats.',
                'is_active' => true,
            ],
            [
                'name' => 'Sweden',
                'code' => 'SE',
                'flag' => '🇸🇪',
                'currency' => 'SEK',
                'language' => 'Swedish',
                'avg_salary_min' => 45000,
                'avg_salary_max' => 90000,
                'visa_required' => false,
                'work_permit_info' => 'EU citizens can work freely.',
                'is_active' => true,
            ],
            [
                'name' => 'Denmark',
                'code' => 'DK',
                'flag' => '🇩🇰',
                'currency' => 'DKK',
                'language' => 'Danish',
                'avg_salary_min' => 50000,
                'avg_salary_max' => 95000,
                'visa_required' => false,
                'work_permit_info' => 'EU citizens can work freely.',
                'is_active' => true,
            ],
            [
                'name' => 'Ireland',
                'code' => 'IE',
                'flag' => '🇮🇪',
                'currency' => 'EUR',
                'language' => 'English',
                'avg_salary_min' => 45000,
                'avg_salary_max' => 100000,
                'visa_required' => false,
                'work_permit_info' => 'EU citizens can work freely. Home to Google, Facebook, Apple.',
                'is_active' => true,
            ],
            [
                'name' => 'France',
                'code' => 'FR',
                'flag' => '🇫🇷',
                'currency' => 'EUR',
                'language' => 'French',
                'avg_salary_min' => 40000,
                'avg_salary_max' => 85000,
                'visa_required' => false,
                'work_permit_info' => 'EU citizens can work freely.',
                'is_active' => true,
            ],
            [
                'name' => 'Portugal',
                'code' => 'PT',
                'flag' => '🇵🇹',
                'currency' => 'EUR',
                'language' => 'Portuguese',
                'avg_salary_min' => 25000,
                'avg_salary_max' => 55000,
                'visa_required' => false,
                'work_permit_info' => 'EU citizens can work freely. NHR tax regime for expats.',
                'is_active' => true,
            ],
            [
                'name' => 'Spain',
                'code' => 'ES',
                'flag' => '🇪🇸',
                'currency' => 'EUR',
                'language' => 'Spanish',
                'avg_salary_min' => 30000,
                'avg_salary_max' => 65000,
                'visa_required' => false,
                'work_permit_info' => 'EU citizens can work freely.',
                'is_active' => true,
            ],
            [
                'name' => 'Luxembourg',
                'code' => 'LU',
                'flag' => '🇱🇺',
                'currency' => 'EUR',
                'language' => 'Luxembourgish, French, German',
                'avg_salary_min' => 60000,
                'avg_salary_max' => 130000,
                'visa_required' => false,
                'work_permit_info' => 'EU citizens can work freely. Highest minimum wage in EU.',
                'is_active' => true,
            ],
        ];

        foreach ($countries as $country) {
            Country::create($country);
        }
    }
}