<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use LaraZeus\Helen\Models\Link;

class HelenSeeder extends Seeder
{
    public function run(): void
    {
        $links = [
            [
                'url' => 'https://larazeus.com',
                'short_key' => 'zeus',
                'notes' => 'Lara Zeus official website',
            ],
            [
                'url' => 'https://larazeus.com/docs',
                'short_key' => 'docs',
                'notes' => 'Lara Zeus documentation',
            ],
            [
                'url' => 'https://demo.larazeus.com/bolt',
                'short_key' => 'bolt',
                'notes' => 'Bolt dynamic forms demo',
            ],
            [
                'url' => 'https://demo.larazeus.com/sky',
                'short_key' => 'sky',
                'notes' => 'Sky CMS & blog demo',
            ],
            [
                'url' => 'https://demo.larazeus.com/thunder',
                'short_key' => 'thunder',
                'notes' => 'Thunder ticketing system demo',
            ],
        ];

        $devices = ['desktop', 'mobile', 'tablet'];
        $browsers = ['Chrome', 'Safari', 'Firefox', 'Edge'];
        $platforms = ['macOS', 'Windows', 'iOS', 'Android'];
        $countries = ['US', 'SA', 'GB', 'DE', 'FR'];

        foreach ($links as $item) {
            $link = Link::query()->create([
                'url' => $item['url'],
                'short_key' => $item['short_key'],
                'user_id' => 1,
                'notes' => $item['notes'],
                'options' => [],
            ]);

            foreach (range(1, 5) as $index) {
                $link->visits()->create([
                    'device' => $devices[array_rand($devices)],
                    'browser' => $browsers[array_rand($browsers)],
                    'platform' => $platforms[array_rand($platforms)],
                    'country' => $countries[array_rand($countries)],
                    'ip' => '127.0.0.' . $index,
                    'referrer' => 'https://larazeus.com',
                    'domain' => 'larazeus.com',
                ]);
            }
        }
    }
}
