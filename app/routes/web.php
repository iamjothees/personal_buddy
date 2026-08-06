<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/preview', 'preview');

Route::get('/api/dummy-search', function (\Illuminate\Http\Request $request) {
    $q = strtolower($request->query('q', ''));
    $data = [
        ['id' => 1, 'title' => 'Project Alpha', 'subtitle' => 'Client: TechCorp'],
        ['id' => 2, 'title' => 'Project Beta', 'subtitle' => 'Client: InnoSys'],
        ['id' => 3, 'title' => 'Learn ESP32', 'subtitle' => 'Category: Hardware'],
        ['id' => 4, 'title' => 'Fix Database Leak', 'subtitle' => 'Category: Maintenance'],
    ];

    if ($q) {
        $data = array_values(array_filter($data, fn($item) => str_contains(strtolower($item['title']), $q)));
    }

    return response()->json($data);
});
