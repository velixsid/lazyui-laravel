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

Route::get('/test/api/datatable', function (Request $request) {
    usleep(900000);

    $rows = [
        ['id' => 1, 'name' => 'Budi Santoso', 'email' => 'budi@example.com', 'department' => 'Engineering', 'salary' => 18500000, 'joined_at' => '2024-02-12'],
        ['id' => 2, 'name' => 'Siti Aminah', 'email' => 'siti@example.com', 'department' => 'Design', 'salary' => 14200000, 'joined_at' => '2023-11-05'],
        ['id' => 3, 'name' => 'Rizky Pratama', 'email' => 'rizky@example.com', 'department' => 'Product', 'salary' => 16800000, 'joined_at' => '2024-06-21'],
        ['id' => 4, 'name' => 'Dewi Lestari', 'email' => 'dewi@example.com', 'department' => 'Marketing', 'salary' => 12900000, 'joined_at' => '2022-08-14'],
        ['id' => 5, 'name' => 'Andi Wijaya', 'email' => 'andi@example.com', 'department' => 'Engineering', 'salary' => 21000000, 'joined_at' => '2021-03-30'],
        ['id' => 6, 'name' => 'Nadia Putri', 'email' => 'nadia@example.com', 'department' => 'Operations', 'salary' => 13400000, 'joined_at' => '2024-01-19'],
        ['id' => 7, 'name' => 'Fajar Nugroho', 'email' => 'fajar@example.com', 'department' => 'Finance', 'salary' => 15600000, 'joined_at' => '2023-07-08'],
        ['id' => 8, 'name' => 'Rina Kusuma', 'email' => 'rina@example.com', 'department' => 'Design', 'salary' => 14900000, 'joined_at' => '2024-09-02'],
    ];

    $search = mb_strtolower(trim((string) $request->input('search.value', '')));
    $departmentFilter = trim((string) $request->input('filters.department', ''));

    $filtered = array_values(array_filter(
        $rows,
        function (array $row) use ($search, $departmentFilter): bool {
            if ($departmentFilter !== '' && strcasecmp($row['department'], $departmentFilter) !== 0) {
                return false;
            }

            if ($search === '') {
                return true;
            }

            return str_contains(mb_strtolower($row['name']), $search)
                || str_contains(mb_strtolower($row['email']), $search)
                || str_contains(mb_strtolower($row['department']), $search);
        }
    ));

    $start = max(0, (int) $request->input('start', 0));
    $length = (int) $request->input('length', 5);
    $sliced = $length > 0 ? array_slice($filtered, $start, $length) : $filtered;

    return response()->json([
        'draw' => (int) $request->input('draw', 1),
        'recordsTotal' => count($rows),
        'recordsFiltered' => count($filtered),
        'data' => $sliced,
    ]);
})->name('test.api.datatable');

if (file_exists(base_path('routes/docs.php'))) {
    require base_path('routes/docs.php');
}

if (file_exists(base_path('routes/presets.php'))) {
    require base_path('routes/presets.php');
}

if (file_exists(base_path('routes/templates.php'))) {
    require base_path('routes/templates.php');
}
