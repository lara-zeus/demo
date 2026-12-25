<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use LaraZeus\Iris\Models\Language;
use LaraZeus\Iris\Models\TextVersion;

class IrisSeeder extends Seeder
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
        Artisan::call('zeus-iris:synchronize');

        if (! TextVersion::query()->exists()) {
            Artisan::call('zeus-iris:synchronize', ['--generate-version' => true]);
        }
    }
}
