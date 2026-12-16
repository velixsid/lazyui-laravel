<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::view('/test', 'test')->name('test');
Route::get('/test/api/options', function (Request $request) {
    usleep(700000);

    $q = mb_strtolower(trim((string) $request->query('q', '')));
    $items = [
        ['value' => 'id', 'label' => 'Indonesia', 'description' => 'Jakarta (UTC+7)'],
        ['value' => 'sg', 'label' => 'Singapore', 'description' => 'Singapore (UTC+8)'],
        ['value' => 'my', 'label' => 'Malaysia', 'description' => 'Kuala Lumpur (UTC+8)'],
        ['value' => 'jp', 'label' => 'Japan', 'description' => 'Tokyo (UTC+9)'],
        ['value' => 'kr', 'label' => 'South Korea', 'description' => 'Seoul (UTC+9)'],
        ['value' => 'us', 'label' => 'United States', 'description' => 'San Francisco (UTC-8)'],
        ['value' => 'gb', 'label' => 'United Kingdom', 'description' => 'London (UTC+0)'],
        ['value' => 'de', 'label' => 'Germany', 'description' => 'Berlin (UTC+1)'],
    ];

    if ($q !== '') {
        $items = array_values(array_filter(
            $items,
            fn (array $item) => str_contains(mb_strtolower($item['label']), $q)
                || str_contains(mb_strtolower($item['description']), $q)
        ));
    }

    return response()->json($items);
})->name('test.api.options');

if (file_exists(base_path('routes/docs.php'))) {
    require base_path('routes/docs.php');
}

if (file_exists(base_path('routes/presets.php'))) {
    require base_path('routes/presets.php');
}

if (file_exists(base_path('routes/templates.php'))) {
    require base_path('routes/templates.php');
}
