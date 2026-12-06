
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoteController;

Route::get('/', function () {
    return view('welcome', [
        'name' => 'Student'
    ]);
})->name('home');

Route::view('/about', 'about');
Route::view('/contact', 'contact');

Route::middleware('auth')->group(function () {
    Route::resource('notes', NoteController::class);
});

Route::view('/tailwind-test', 'tailwind-test');

require __DIR__.'/settings.php';
