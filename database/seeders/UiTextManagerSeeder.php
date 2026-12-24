<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use LaraZeus\UiTextManager\Models\Language;
use LaraZeus\UiTextManager\Models\TextVersion;

class UiTextManagerSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['en', 'English', 'ltr'], ['ar', 'Arabic', 'rtl']] as [$code, $name, $direction]) {
            Language::query()->updateOrCreate(
                ['code' => $code],
                ['name' => $name, 'direction' => $direction, 'status' => 'ACTIVE'],
            );
        }

        // imports every file under lang/ (all locale folders, including the framework files); only the
        // ACTIVE languages en and ar are shown in the panel and published in versions
        Artisan::call('zeus-ui-text-manager:synchronize');

        if (! TextVersion::query()->exists()) {
            Artisan::call('zeus-ui-text-manager:synchronize', ['--generate-version' => true]);
        }
    }
}
