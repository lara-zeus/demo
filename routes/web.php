<?php

use App\Http\Controllers\ProfileController;
use App\Livewire\Land;
use App\Livewire\Land2;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

Route::view('/', 'welcome');
Route::get('/land', Land::class)->name('land');
Route::get('/land2', Land2::class)->name('land2');
Route::redirect('/login', '/admin/login')->name('login');

Route::post('/forms', function () {
    // test callbacks for bolt
    $code = Str::random(4, 5);

    DB::table('logger')->insert([
        'form_id' => request('form_id'),
        'response' => request('response'),
        'code' => $code,
    ]);

    return response()->json([
        'message' => 'your code is ' . $code,
        'state' => 'faild',
    ]);
});

Route::view('embed', 'embed');

Route::get('lang/{lang}', function ($lang) {
    if (in_array($lang, array_column(config('app.locales', []), 'code'), true)) {
        session()->put('current_lang', $lang);
    } else {
        session()->put('current_lang', 'en');
    }

    return redirect(url()->previousPath());
});

Route::get('icons', function () {
    if (app()->isLocal()) {
        $json = json_decode(file_get_contents(base_path('icons/tabler-nodes-outline.json')), false, 512, JSON_THROW_ON_ERROR);
        $items = collect($json)
            ->keys()
            ->toArray();
        foreach ($items as $item) {
            echo 'case ' . str($item)->title()->studly()->toString() . " = '$item';<br>";
        }
    }
});

Route::get('theme/{theme}', function ($theme) {
    session()->put('current_theme', $theme);

    return redirect(url()->previousPath());
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
