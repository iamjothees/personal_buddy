<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\IdeaController;
use App\Http\Controllers\WorkLogController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::put('tasks/reorder', [TaskController::class, 'reorder'])->name('tasks.reorder');
Route::resource('tasks', TaskController::class)->except(['create', 'show', 'edit']);
Route::get('/ideas', [IdeaController::class, 'index'])->name('ideas.index');
Route::get('/logs', [WorkLogController::class, 'index'])->name('logs.index');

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
