<?php

namespace Database\Seeders\Concerns;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Random\RandomException;
use Throwable;

trait HasImage
{
    /**
     * @throws RandomException
     */
    public function getImage(
        string $directory,
        bool $withMedia = false,
        string $disk = 'public'
    ): string | int {
        $randName = $this->faker->word() . '-' . $this->faker->randomNumber();
        $fullFileName = $directory . '/' . $randName . '.png';

        $imageContent = $this->getSeedImageContent($directory, $randName);
        Storage::disk($disk)->put($fullFileName, $imageContent);

        if ($withMedia) {
            $path = Storage::disk($disk)->path($fullFileName);
            $imageInfo = getimagesize($path) ?: [0, 0, 'mime' => 'image/png'];

            return DB::table('curator_media')
                ->insertGetId([
                    'name' => $randName,
                    'path' => $fullFileName,
                    'ext' => 'png',
                    'type' => $imageInfo['mime'] ?? 'image/png',
                    'alt' => $this->faker->words(random_int(3, 8), true),
                    'title' => $randName,
                    'caption' => $randName,
                    'description' => $randName,
                    'width' => $imageInfo[0] ?? 0,
                    'height' => $imageInfo[1] ?? 0,
                    'disk' => $disk,
                    'directory' => $directory,
                    'size' => Storage::disk($disk)->size($fullFileName),
                    'created_at' => now(),
                ]);
        }

        return $fullFileName;
    }

    /**
     * Return cached seed image bytes, fetching from picsum.photos only when the local pool is not yet populated.
     */
    protected function getSeedImageContent(string $directory, string $seed): string
    {
        $cacheDisk = Storage::disk('local');
        $cacheDir = 'seed-images/' . $directory;
        $cachedFiles = $cacheDisk->files($cacheDir);
        $maxPoolSize = 5;

        if (count($cachedFiles) >= $maxPoolSize) {
            return $cacheDisk->get($cachedFiles[array_rand($cachedFiles)]);
        }

        $imgUrl = 'https://picsum.photos/seed/' . urlencode($seed) . '/1300/700';

        try {
            $response = Http::timeout(10)
                ->withUserAgent('LaraZeus-Demo-Seeder/1.0')
                ->retry(2, 500)
                ->get($imgUrl);

            if ($response->successful() && str_starts_with((string) $response->header('Content-Type'), 'image/')) {
                $content = $response->body();
                $cacheDisk->put($cacheDir . '/' . $seed . '.png', $content);

                return $content;
            }
        } catch (Throwable) {
            // Fall back to existing cached image or generated placeholder below.
        }

        if ($cachedFiles !== []) {
            return $cacheDisk->get($cachedFiles[array_rand($cachedFiles)]);
        }

        return $this->generatePlaceholderPng();
    }

    /**
     * Generate a minimal valid PNG image when remote fetching is unavailable.
     */
    protected function generatePlaceholderPng(int $width = 1300, int $height = 700): string
    {
        $image = imagecreatetruecolor($width, $height);
        $background = imagecolorallocate($image, 226, 232, 240);
        imagefill($image, 0, 0, $background);

        ob_start();
        imagepng($image);
        $content = (string) ob_get_clean();
        imagedestroy($image);

        return $content;
    }
}
