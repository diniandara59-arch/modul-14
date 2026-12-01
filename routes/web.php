<?php

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::redirect('/', '/employees');

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'authenticate'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::get('home', [HomeController::class, 'index'])->name('home');
    Route::get('profile', ProfileController::class)->name('profile');
    Route::resource('employees', EmployeeController::class);
    Route::get('download-file/{employeeId}', [EmployeeController::class, 'downloadFile'])->name('employees.downloadFile');
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');


    // Bab 5: Disk local dan public
    Route::get('/local-disk', function () {
        Storage::disk('local')->put('local-example.txt', 'This is local example content');
        return Storage::disk('local')->path('local-example.txt');
    });

    Route::get('/public-disk', function () {
        Storage::disk('public')->put('public-example.txt', 'This is public example content');
        return Storage::disk('public')->url('public-example.txt');
    });

    // Bab 6.1: Menampilkan isi file
    Route::get('/retrieve-local-file', function () {
        if (Storage::disk('local')->exists('local-example.txt')) {
            $contents = Storage::disk('local')->get('local-example.txt');
        } else {
            $contents = 'File does not exist';
        }
        return $contents;
    });

    Route::get('/retrieve-public-file', function () {
        if (Storage::disk('public')->exists('public-example.txt')) {
            $contents = Storage::disk('public')->get('public-example.txt');
        } else {
            $contents = 'File does not exist';
        }
        return $contents;
    });

    // Bab 6.2: Mengunduh file
    Route::get('/download-local-file', function () {
        return Storage::disk('local')->download('local-example.txt', 'local-file.txt');
    });

    Route::get('/download-public-file', function () {
        return Storage::disk('public')->download('public-example.txt', 'public-file.txt');
    });

    // Bab 6.3: URL, ukuran, dan lokasi file
    Route::get('/file-url', function () {
        return Storage::disk('public')->url('public-example.txt');
    });

    Route::get('/file-size', function () {
        return Storage::disk('local')->size('local-example.txt');
    });

    Route::get('/file-path', function () {
        return Storage::disk('local')->path('local-example.txt');
    });

    // Bab 7.1: Upload lewat form
    Route::get('/upload-example', function () {
        return view('upload_example', ['pageTitle' => 'Upload Example']);
    });

    Route::post('/upload-example', function (Request $request) {
        $path = $request->file('avatar')->store('avatars', 'public');
        return Storage::disk('public')->url($path);
    })->name('upload-example');

Route::get('/upload-example', function () {
    return view('upload_example', ['pageTitle' => 'Upload Example']);
});

Route::post('/upload-example', function (Request $request) {
    $path = $request->file('avatar')->store('avatars', 'public');
    return Storage::disk('public')->url($path);
})->name('upload-example');

    Route::get('/delete-local-file', function () {
        Storage::disk('local')->delete('local-example.txt');
        return 'Deleted';
    });

    Route::get('/delete-public-file', function () {
        Storage::disk('public')->delete('public-example.txt');
        return 'Deleted';
    });

});
