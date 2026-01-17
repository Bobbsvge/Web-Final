<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JournalSubmissionController;

Route::get('/', function () {
    return view('Home');
});

Route::get('Tentang-Jurnal', function () {
    return view('Tentang-Jurnal');
});

Route::get('Contact', function () {
    return view('Contact');
});

Route::get('Archives', function () {
    return view('Archives');
});

Route::get('Fokus-&-Scope', function () {
    return view('Fokus-&-Scope');
});

Route::get('Submit-Artikel', function () {
    return view('Submit-Artikel');
});

Route::get('Ajukan-Jurnal-TA', [JournalSubmissionController::class, 'index'])->name('Ajukan-Jurnal-TA');
Route::post('Ajukan-Jurnal-TA', [JournalSubmissionController::class, 'store']);

Route::get('Dewan-Redaksi', function () {
    return view('Dewan-Redaksi');
});

Route::get('Panduan-Penulisan', function () {
    return view('Panduan-Penulisan');
});
