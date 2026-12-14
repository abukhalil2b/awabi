<?php

/*
|--------------------------------------------------------------------------
| المسابقة عن بُعد — مسارات مستقلة عن المسابقة الحضورية
|--------------------------------------------------------------------------
| المتسابق: /remote/...  (حارس دخول مستقل: contestant)
| الإدارة:  /admin/remote/...  (داخل لوحة الإدارة الموحّدة، صلاحية remote.manage)
*/

use App\Http\Controllers\Remote\Admin\ContestantController as AdminContestantController;
use App\Http\Controllers\Remote\Admin\LeaderboardController as AdminLeaderboardController;
use App\Http\Controllers\Remote\Admin\QuestionController as AdminQuestionController;
use App\Http\Controllers\Remote\AuthController;
use App\Http\Controllers\Remote\ContestantController;
use Illuminate\Support\Facades\Route;

Route::prefix('remote')->name('remote.')->group(function () {

    Route::middleware('guest:contestant')->group(function () {
        Route::get('register', [AuthController::class, 'showRegister'])->name('register');
        Route::post('register', [AuthController::class, 'register'])
            ->middleware('throttle:10,1')
            ->name('register.store');

        Route::get('login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AuthController::class, 'login'])
            ->middleware('throttle:10,1')
            ->name('login.store');
    });

    Route::middleware('auth:contestant')->group(function () {
        Route::get('/', [ContestantController::class, 'dashboard'])->name('home');
        Route::post('questions/{question}/answer', [ContestantController::class, 'answer'])
            ->middleware('throttle:20,1')
            ->name('answer');

        Route::get('password', [ContestantController::class, 'editPassword'])->name('password.edit');
        Route::put('password', [ContestantController::class, 'updatePassword'])->name('password.update');

        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    });
});

Route::prefix('admin/remote')
    ->name('admin.remote.')
    ->middleware(['auth:web', 'userPermission:remote.manage'])
    ->group(function () {
        Route::get('questions', [AdminQuestionController::class, 'index'])->name('questions.index');
        Route::get('questions/create', [AdminQuestionController::class, 'create'])->name('questions.create');
        Route::post('questions', [AdminQuestionController::class, 'store'])->name('questions.store');
        Route::get('questions/{question}', [AdminQuestionController::class, 'show'])->name('questions.show');
        Route::get('questions/{question}/edit', [AdminQuestionController::class, 'edit'])->name('questions.edit');
        Route::put('questions/{question}', [AdminQuestionController::class, 'update'])->name('questions.update');
        Route::delete('questions/{question}', [AdminQuestionController::class, 'destroy'])->name('questions.destroy');
        Route::post('questions/{question}/open', [AdminQuestionController::class, 'open'])->name('questions.open');
        Route::post('questions/{question}/close', [AdminQuestionController::class, 'close'])->name('questions.close');

        Route::get('contestants', [AdminContestantController::class, 'index'])->name('contestants.index');
        Route::post('contestants/reset-scores', [AdminContestantController::class, 'resetScores'])->name('contestants.reset_scores');
        Route::delete('contestants/destroy-all', [AdminContestantController::class, 'destroyAll'])->name('contestants.destroy_all');
        Route::post('contestants/{contestant}/reset-password', [AdminContestantController::class, 'resetPassword'])->name('contestants.reset_password');
        Route::delete('contestants/{contestant}', [AdminContestantController::class, 'destroy'])->name('contestants.destroy');

        Route::get('leaderboard', [AdminLeaderboardController::class, 'index'])->name('leaderboard');
        Route::get('leaderboard/export', [AdminLeaderboardController::class, 'export'])->name('leaderboard.export');
        Route::get('raffle', [AdminLeaderboardController::class, 'raffle'])->name('raffle');
    });
