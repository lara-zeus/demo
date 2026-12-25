<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use LaraZeus\Hera\Models\Scan;
use LaraZeus\Hera\Models\Score;

class HeraSeeder extends Seeder
{
    public function run(): void
    {
        $scan = Scan::query()->create([
            'pages' => 4,
            'total_checks' => 24,
            'failed_checks' => [
                'meta_description_length' => 1,
                'open_graph_image' => 1,
            ],
            'time' => 1.42,
            'started_at' => now()->subSeconds(2),
            'finished_at' => now(),
        ]);

        $pages = [
            ['url' => url('/'), 'score' => 92, 'failed' => ['open_graph_image']],
            ['url' => url('/bolt'), 'score' => 96, 'failed' => []],
            ['url' => url('/sky'), 'score' => 88, 'failed' => ['meta_description_length']],
            ['url' => url('/thunder'), 'score' => 95, 'failed' => []],
        ];

        $allChecks = [
            'title_tag',
            'meta_description_length',
            'canonical_url',
            'h1_heading',
            'open_graph_image',
            'robots_indexable',
        ];

        foreach ($pages as $page) {
            $successful = array_values(array_diff($allChecks, $page['failed']));

            Score::query()->create([
                'seo_scan_id' => $scan->id,
                'url' => $page['url'],
                'score' => $page['score'],
                'checks' => [
                    'successful' => $successful,
                    'failed' => $page['failed'],
                ],
            ]);
        }
    }
}
