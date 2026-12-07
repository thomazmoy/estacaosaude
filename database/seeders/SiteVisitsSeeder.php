<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\SiteVisit;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class SiteVisitsSeeder extends Seeder
{
    public function run(): void
    {
        // Se já houver histórico amplo de 1 ano, não sobrescreve
        if (SiteVisit::where('visited_at', '<=', Carbon::today()->subMonths(6)->toDateString())->exists()) {
            return;
        }

        SiteVisit::truncate();

        $pages = [
            '/' => 45,
            '/consultas' => 20,
            '/exames' => 15,
            '/agendamento' => 12,
            '/sobre-nos' => 4,
            '/cartao-beneficios' => 3,
            '/contato' => 1,
        ];

        $devices = ['mobile' => 65, 'desktop' => 30, 'tablet' => 5];
        $visits = [];

        // Gera dados para os últimos 365 dias (1 ano completo)
        for ($i = 365; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $isWeekend = $date->isWeekend();
            // Tendência de crescimento nos últimos meses
            $growthFactor = 1 + ((365 - $i) / 365) * 0.8;
            $baseVisits = (int) (($isWeekend ? rand(25, 45) : rand(45, 80)) * $growthFactor);
            $uniqueVisitorsCount = (int) ($baseVisits * rand(60, 75) / 100);

            $ipPool = [];
            for ($u = 0; $u < $uniqueVisitorsCount; $u++) {
                $ipPool[] = hash('sha256', "ip-{$i}-{$u}-clinicabase");
            }

            for ($v = 0; $v < $baseVisits; $v++) {
                $ipHash = $ipPool[array_rand($ipPool)];
                $path = $this->weightedRandom($pages);
                $device = $this->weightedRandom($devices);
                $hour = rand(7, 22);
                $minute = rand(0, 59);

                $visits[] = [
                    'ip_hash' => $ipHash,
                    'path' => $path,
                    'method' => 'GET',
                    'referer' => rand(0, 1) ? 'https://google.com' : 'direct',
                    'user_agent' => 'Mozilla/5.0 Clinicabase Visitor',
                    'device' => $device,
                    'visited_at' => $date->toDateString(),
                    'created_at' => $date->copy()->setTime($hour, $minute),
                    'updated_at' => $date->copy()->setTime($hour, $minute),
                ];

                if (count($visits) >= 1000) {
                    SiteVisit::insert($visits);
                    $visits = [];
                }
            }
        }

        if (! empty($visits)) {
            SiteVisit::insert($visits);
        }
    }

    /**
     * @param  array<string, int>  $weightedItems
     */
    protected function weightedRandom(array $weightedItems): string
    {
        $rand = rand(1, array_sum($weightedItems));
        $running = 0;

        foreach ($weightedItems as $item => $weight) {
            $running += $weight;
            if ($rand <= $running) {
                return $item;
            }
        }

        return (string) array_key_first($weightedItems);
    }
}
