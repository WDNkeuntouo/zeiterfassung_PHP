<?php

namespace Database\Seeders;

use App\Models\Jahr;
use App\Models\Monat;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JahrMonatSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $daten = [
            2026 => [
                'jahr_stunden' => 918,
                'monate' => [
                    ['name' => 'Januar',    'monat_stunden' => 152],
                    ['name' => 'Februar',   'monat_stunden' => 160],
                    ['name' => 'März',      'monat_stunden' => 148],
                    ['name' => 'April',     'monat_stunden' => 166],
                    ['name' => 'Mai',       'monat_stunden' => 150],
                    ['name' => 'Juni',      'monat_stunden' => 142],
                    ['name' => 'Juli',      'monat_stunden' => 0],
                    ['name' => 'August',    'monat_stunden' => 0],
                    ['name' => 'September', 'monat_stunden' => 0],
                    ['name' => 'Oktober',   'monat_stunden' => 0],
                    ['name' => 'November',  'monat_stunden' => 0],
                    ['name' => 'Dezember',  'monat_stunden' => 0],
                ]
            ],2025 => [
                'jahr_stunden' => 1836,
                'monate' => [
                    ['name' => 'Januar',    'monat_stunden' => 168],
                    ['name' => 'Februar',   'monat_stunden' => 160],
                    ['name' => 'März',      'monat_stunden' => 176],
                    ['name' => 'April',     'monat_stunden' => 168],
                    ['name' => 'Mai',       'monat_stunden' => 160],
                    ['name' => 'Juni',      'monat_stunden' => 152],
                    ['name' => 'Juli',      'monat_stunden' => 88],
                    ['name' => 'August',    'monat_stunden' => 120],
                    ['name' => 'September', 'monat_stunden' => 168],
                    ['name' => 'Oktober',   'monat_stunden' => 176],
                    ['name' => 'November',  'monat_stunden' => 160],
                    ['name' => 'Dezember',  'monat_stunden' => 140],
                ]
            ],
            2024 => [
                'jahr_stunden' => 1792,
                'monate' => [
                    ['name' => 'Januar',    'monat_stunden' => 160],
                    ['name' => 'Februar',   'monat_stunden' => 152],
                    ['name' => 'März',      'monat_stunden' => 168],
                    ['name' => 'April',     'monat_stunden' => 160],
                    ['name' => 'Mai',       'monat_stunden' => 168],
                    ['name' => 'Juni',      'monat_stunden' => 160],
                    ['name' => 'Juli',      'monat_stunden' => 96],
                    ['name' => 'August',    'monat_stunden' => 104],
                    ['name' => 'September', 'monat_stunden' => 160],
                    ['name' => 'Oktober',   'monat_stunden' => 168],
                    ['name' => 'November',  'monat_stunden' => 152],
                    ['name' => 'Dezember',  'monat_stunden' => 144],
                ]
            ],
            2023 => [
                'jahr_stunden' => 1798,
                'monate' => [
                    ['name' => 'Januar',    'monat_stunden' => 156],
                    ['name' => 'Februar',   'monat_stunden' => 150],
                    ['name' => 'März',      'monat_stunden' => 172],
                    ['name' => 'April',     'monat_stunden' => 160],
                    ['name' => 'Mai',       'monat_stunden' => 164],
                    ['name' => 'Juni',      'monat_stunden' => 158],
                    ['name' => 'Juli',      'monat_stunden' => 100],
                    ['name' => 'August',    'monat_stunden' => 108],
                    ['name' => 'September', 'monat_stunden' => 166],
                    ['name' => 'Oktober',   'monat_stunden' => 170],
                    ['name' => 'November',  'monat_stunden' => 156],
                    ['name' => 'Dezember',  'monat_stunden' => 138],
                ]
            ],
            2022 => [
                'jahr_stunden' => 1756,
                'monate' => [
                    ['name' => 'Januar',    'monat_stunden' => 150],
                    ['name' => 'Februar',   'monat_stunden' => 146],
                    ['name' => 'März',      'monat_stunden' => 168],
                    ['name' => 'April',     'monat_stunden' => 154],
                    ['name' => 'Mai',       'monat_stunden' => 162],
                    ['name' => 'Juni',      'monat_stunden' => 166],
                    ['name' => 'Juli',      'monat_stunden' => 92],
                    ['name' => 'August',    'monat_stunden' => 116],
                    ['name' => 'September', 'monat_stunden' => 158],
                    ['name' => 'Oktober',   'monat_stunden' => 162],
                    ['name' => 'November',  'monat_stunden' => 150],
                    ['name' => 'Dezember',  'monat_stunden' => 132],
                ]
            ],
        ];

        foreach ($daten as $jahrZahl => $jahrData) {

            $jahr = Jahr::updateOrCreate(
                ['name' => $jahrZahl],
                ['jahr_stunden' => $jahrData['jahr_stunden'] * 60]
            );

            $syncData = [];

            foreach ($jahrData['monate'] as $monatData) {
                $monat = Monat::firstOrCreate(['name' => $monatData['name']]);
                $syncData[$monat->id] = [
                    'monat_stunden' => $monatData['monat_stunden'] * 60
                ];
            }
            $jahr->monats()->syncWithoutDetaching($syncData);
        }
    }
}
