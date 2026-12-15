<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\LectureController;
use App\Http\Controllers\MediaFileController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Route::inertia('/', 'Welcome')->name('home');
Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    // Route::inertia('dashboard', 'Dashboard')->name('dashboard');
    Route::get('dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');
});

// Route::prefix('admin')->middleware('permission:create course|edit course|delete course')->group(function(){
//     Route::resource('courses', CourseController::class);
// });
// Route::prefix('admin')->middleware('permission:create lecture|edit lecture|ddelete lecture')->group(function(){
//     Route::resource('courses', LectureController::class);
// });

Route::prefix('admin')->group(function () {
    Route::get('/courses/{course}/lectures', [CourseController::class, 'lectures'])->name('course_lectures');
    Route::post('/lectures/{lecture}/files/reorder', [MediaFileController::class, 'reorder'])
    ->name('files.reorder');
    Route::post('/lectures/{course}/reorder', [LectureController::class, 'reorder'])
    ->name('lectures.reorder');
    Route::resource('courses', CourseController::class)->middleware('permission:create course|edit course|delete course');
    Route::resource('courses.lectures', LectureController::class)->except(['index'])->middleware('permission:create lecture|edit lecture|delete lecture');
    Route::group([], function () {
        Route::get('/files/{file}/download', [MediaFileController::class, 'download'])
            ->name('files.download');
        Route::delete('/files/{file}/delete', [MediaFileController::class, 'delete'])
            ->name('files.delete');
    });

});

require __DIR__ . '/settings.php';
