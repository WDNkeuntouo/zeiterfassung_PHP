<?php

namespace Database\Seeders;

use App\Models\Arbeitszeit;
use App\Models\Jahr;
use App\Models\Monat;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ArbeitszeitSeeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $orte = ['Büro', 'Homeoffice', 'Remote'];
        $taetigkeiten = ['Entwicklung', 'Meeting', 'Dokumentation', 'Support', 'Planung', 'Testing'];


        $daten = [
            2026 => [
                'Januar' => 152,
                'Februar' => 160,
                'März' => 148,
                'April' => 166,
                'Mai' => 150,
                'Juni' => 72,
            ],
            2025 => [
                'Januar' => 168,
                'Februar' => 160,
                'März' => 176,
                'April' => 168,
                'Mai' => 160,
                'Juni' => 152,
                'Juli' => 88,
                'August' => 120,
                'September' => 168,
                'Oktober' => 176,
                'November' => 160,
                'Dezember' => 140,
            ],
            2024 => [
                'Januar' => 160,
                'Februar' => 152,
                'März' => 168,
                'April' => 160,
                'Mai' => 168,
                'Juni' => 160,
                'Juli' => 96,
                'August' => 104,
                'September' => 160,
                'Oktober' => 168,
                'November' => 152,
                'Dezember' => 144,
            ],
            2023 => [
                'Januar' => 156,
                'Februar' => 150,
                'März' => 172,
                'April' => 160,
                'Mai' => 164,
                'Juni' => 158,
                'Juli' => 100,
                'August' => 108,
                'September' => 166,
                'Oktober' => 170,
                'November' => 156,
                'Dezember' => 138,
            ],
            2022 => [
                'Januar' => 150,
                'Februar' => 146,
                'März' => 168,
                'April' => 154,
                'Mai' => 162,
                'Juni' => 166,
                'Juli' => 92,
                'August' => 116,
                'September' => 158,
                'Oktober' => 162,
                'November' => 150,
                'Dezember' => 132,
            ],
        ];

        // Mapping nom du mois allemand → numéro
        $monatNummer = [
            'Januar' => 1, 'Februar' => 2, 'März' => 3,
            'April' => 4, 'Mai' => 5, 'Juni' => 6,
            'Juli' => 7, 'August' => 8, 'September' => 9,
            'Oktober' => 10, 'November' => 11, 'Dezember' => 12,
        ];

        foreach ($daten as $jahr => $monate) {
            foreach ($monate as $monatName => $gesamtStunden) {

                $monat = Monat::where('name', $monatName)->first();
                $jahrModel = Jahr::where('name', $jahr)->first();
                if (!$monat) continue;

                $monatNum = $monatNummer[$monatName];

                $restStunden = $gesamtStunden;  // heures restantes à distribuer
                $datum = Carbon::create($jahr, $monatNum, 1);
                while ($restStunden > 0) {
                    // On saute les weekends
                    if ($datum->isWeekend()) {
                        $datum->addDay();
                        continue;
                    }

                    // Si on déborde sur le mois suivant, on arrête
                    if ($datum->month !== $monatNum) break;

                    // Débuts possibles en minutes depuis minuit
                    $beginnOptions = [
                        8 * 60,        // 08:00
                        8 * 60 + 30,   // 08:30
                        9 * 60,        // 09:00
                        9 * 60 + 30,   // 09:30
                        10 * 60,       // 10:00
                        12 * 60,       // 12:00
                    ];

                    // Pauses possibles en minutes
                    $pauseOptions = [0, 30, 45, 60];

                    // Journée entre 6h et 9h, dernière journée = ce qui reste
                    $maxTag = min(9, $restStunden);
                    $minTag = min(6, $restStunden);
                    $tagStunden = $restStunden <= 6
                        ? $restStunden
                        : round(($minTag + lcg_value() * ($maxTag - $minTag)) * 2) / 2; // multiple de 0.5
                    // Pause aléatoire (0 min si journée < 6h)
                    $pauseMinutes = $tagStunden >= 6
                        ? $pauseOptions[array_rand($pauseOptions)]
                        : 0;
                    // Début aléatoire
                    $beginnMinutes = $beginnOptions[array_rand($beginnOptions)];
                    $beginn = sprintf('%02d:%02d', intdiv($beginnMinutes, 60), $beginnMinutes % 60);

                    // Fin = début + heures travaillées + pause
                    $endeMinutes = $beginnMinutes + ($tagStunden * 60) + $pauseMinutes;
                    $ende = sprintf('%02d:%02d', intdiv($endeMinutes, 60), $endeMinutes % 60);
                    // Formatage pause
                    $pause = sprintf('%02d:%02d', intdiv($pauseMinutes, 60), $pauseMinutes % 60);

                    Arbeitszeit::create([
                        'datum' => $datum->toDateString(),
                        'beginn' => $beginn,
                        'ende' => $ende,
                        'pause' => $pause,
                        'arbeit_stunden' => number_format($tagStunden, 1),
                        'ort' => $orte[array_rand($orte)],
                        'taetigkeit' => $taetigkeiten[array_rand($taetigkeiten)],
                        'notiz' => null,
                        'monat_id' => $monat->id,
                        'jahr_id' => $jahrModel->id,
                    ]);

                    $restStunden -= $tagStunden;
                    $datum->addDay();
                }
            }
        }
    }
}
