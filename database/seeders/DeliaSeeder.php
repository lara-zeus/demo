<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use LaraZeus\Delia\Models\Bookmark;

class DeliaSeeder extends Seeder
{
    public function run(): void
    {
        $bookmarks = [
            ['url' => '/admin/forms', 'title' => 'Bolt Forms', 'icon' => 'heroicon-o-document-text'],
            ['url' => '/admin/tickets', 'title' => 'Thunder Tickets', 'icon' => 'heroicon-o-ticket'],
            ['url' => '/admin/posts', 'title' => 'Sky Posts', 'icon' => 'heroicon-o-newspaper'],
            ['url' => '/admin/links', 'title' => 'Helen Short Links', 'icon' => 'heroicon-o-link'],
        ];

        foreach ($bookmarks as $bookmark) {
            Bookmark::query()->create([
                'url' => $bookmark['url'],
                'title' => $bookmark['title'],
                'icon' => $bookmark['icon'],
                'user_id' => 1,
            ]);
        }
    }
}
