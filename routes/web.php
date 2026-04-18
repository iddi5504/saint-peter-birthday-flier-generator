<?php

use App\Http\Controllers\BirthdaySubmissionController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

// Public submission routes (unauthenticated)
Route::get('submit', [BirthdaySubmissionController::class, 'create'])->name('birthday-submissions.create');
Route::post('submit', [BirthdaySubmissionController::class, 'store'])->name('birthday-submissions.store');
Route::get('submit/success/{birthday_submission}', [BirthdaySubmissionController::class, 'successPage'])->name('birthday-submissions.success');

// Admin dashboard and management routes (authenticated)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
    // Birthday submission management (admin only)
    Route::get('submissions', [BirthdaySubmissionController::class, 'index'])->name('birthday-submissions.index');
    Route::get('submissions/{birthday_submission}', [BirthdaySubmissionController::class, 'show'])->name('birthday-submissions.show');
    Route::get('submissions/{birthday_submission}/edit', [BirthdaySubmissionController::class, 'edit'])->name('birthday-submissions.edit');
    Route::put('submissions/{birthday_submission}', [BirthdaySubmissionController::class, 'update'])->name('birthday-submissions.update');
    Route::delete('submissions/{birthday_submission}', [BirthdaySubmissionController::class, 'destroy'])->name('birthday-submissions.destroy');
});

require __DIR__.'/settings.php';
