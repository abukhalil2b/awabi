<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CateController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\AnswerController;
use App\Http\Controllers\RoundplayController;
use App\Http\Controllers\TeamRegistrationController;
use App\Http\Controllers\PermissionController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// الصفحة الرئيسية العامة (المسابقتان) — المستخدمون المسجّلون يُوجَّهون للوحاتهم
Route::get('/', HomeController::class)->name('home');

Route::get('questions_archive', [QuestionController::class, 'archiveIndex'])
    ->middleware(['auth', 'userPermission:questions_archive'])
    ->name('questions_archive');

Route::post('admin/attendance/question/restore/{question}', [QuestionController::class, 'restore'])
    ->middleware(['auth', 'userPermission:attendance.question.archive'])
    ->name('admin.attendance.question.restore');


/*
|--------------------------------------------------------------------------
|   admin
|--------------------------------------------------------------------------
*/


Route::middleware(['auth'])->group(function () {
    // user
    Route::get('admin/attendance/user/create', [UserController::class, 'create'])
        ->middleware('userPermission:attendance.user.create')
        ->name('admin.attendance.user.create');

    Route::post('admin/attendance/user/reset-password', [UserController::class, 'resetPassword'])
        ->middleware('userPermission:attendance.user.create')
        ->name('admin.attendance.user.reset_password');

    Route::post('admin/attendance/user/reset-name', [UserController::class, 'resetName'])
        ->middleware('userPermission:attendance.user.create')
        ->name('admin.attendance.user.reset_name');

    Route::get('admin/attendance/user/show/{id}', [UserController::class, 'show'])
        ->middleware('userPermission:attendance.user.show')
        ->name('admin.attendance.user.show');

    // إنشاء حسابات المتسابقين الحضوريين — من الإدارة فقط
    Route::post('admin/attendance/user/store', [UserController::class, 'store'])
        ->middleware('userPermission:attendance.user.create')
        ->name('admin.attendance.user.store');

    Route::put('admin/attendance/user/{id}', [UserController::class, 'update'])
        ->middleware('userPermission:attendance.user.create')
        ->name('admin.attendance.user.update');

    Route::delete('admin/attendance/user/{id}', [UserController::class, 'destroy'])
        ->middleware('userPermission:attendance.user.create')
        ->name('admin.attendance.user.destroy');

    // roundplay
    Route::get('admin/attendance/roundplay/create', [RoundplayController::class, 'create'])
        ->middleware('userPermission:attendance.roundplay.create')
        ->name('admin.attendance.roundplay.create');

    Route::post('admin/attendance/roundplay/store', [RoundplayController::class, 'store'])
        ->middleware('userPermission:attendance.roundplay.create')
        ->name('admin.attendance.roundplay.store');

    Route::get('admin/attendance/roundplay/show/{roundplay}', [RoundplayController::class, 'show'])
        ->middleware('userPermission:attendance.roundplay.show')
        ->name('admin.attendance.roundplay.show');

    Route::post('admin/attendance/roundplay/update/{roundplay}', [RoundplayController::class, 'update'])
        ->middleware('userPermission:attendance.roundplay.show')
        ->name('admin.attendance.roundplay.update');

    Route::post('admin/attendance/roundplay/activate/{roundplay}', [RoundplayController::class, 'activate'])
        ->middleware('userPermission:attendance.roundplay.show')
        ->name('admin.attendance.roundplay.activate');

    Route::post('admin/attendance/roundplay/delete-answers/{roundplay}', [RoundplayController::class, 'deleteAnswers'])
        ->middleware('userPermission:attendance.roundplay.show')
        ->name('admin.attendance.roundplay.delete_answers');

    Route::post('admin/attendance/roundplay/delete-users/{roundplay}', [RoundplayController::class, 'deleteUsers'])
        ->middleware('userPermission:attendance.roundplay.show')
        ->name('admin.attendance.roundplay.delete_users');

    Route::get('admin/attendance/user_roundplay/{roundplay}', [RoundplayController::class, 'userRoundplay'])
        ->middleware('userPermission:attendance.user_roundplay')
        ->name('admin.attendance.user_roundplay');

    Route::post('admin/attendance/user_roundplay/{roundplay}/toggle', [RoundplayController::class, 'toggleUser'])
        ->middleware('userPermission:attendance.user_roundplay')
        ->name('admin.attendance.user_roundplay.toggle');

    // cate
    Route::get('admin/attendance/cate/create', [CateController::class, 'create'])
        ->middleware('userPermission:attendance.cate.create')
        ->name('admin.attendance.cate.create');

    Route::post('admin/attendance/cate/store', [CateController::class, 'store'])
        ->middleware('userPermission:attendance.cate.create')
        ->name('admin.attendance.cate.store');

    Route::post('admin/attendance/cate/update/{cate}', [CateController::class, 'update'])
        ->middleware('userPermission:attendance.question.create')
        ->name('admin.attendance.cate.update');

    Route::post('admin/attendance/cate/toggle-status/{cate}', [CateController::class, 'toggleStatus'])
        ->middleware('userPermission:attendance.question.create')
        ->name('admin.attendance.cate.toggle_status');

    // question
    Route::get('admin/attendance/question/create/{cate}', [QuestionController::class, 'create'])
        ->middleware('userPermission:attendance.question.create')
        ->name('admin.attendance.question.create');

    Route::post('admin/attendance/question/store/{cate}', [QuestionController::class, 'store'])
        ->middleware('userPermission:attendance.question.create')
        ->name('admin.attendance.question.store');

    Route::get('admin/attendance/question/edit/{question}', [QuestionController::class, 'edit'])
        ->middleware('userPermission:attendance.question.edit')
        ->name('admin.attendance.question.edit');

    Route::post('admin/attendance/question/update/{question}', [QuestionController::class, 'update'])
        ->middleware('userPermission:attendance.question.edit')
        ->name('admin.attendance.question.update');

    Route::post('admin/attendance/question/archive/{question}', [QuestionController::class, 'archive'])
        ->middleware('userPermission:attendance.question.archive')
        ->name('admin.attendance.question.archive');

    // dashboard
    Route::get('admin/dashboard', [ProfileController::class, 'adminDashboard'])->name('admin.dashboard');
});


/*
|--------------------------------------------------------------------------
| attendance
|--------------------------------------------------------------------------
*/
Route::group(['middleware' => ['auth'], 'prefix' => 'attendance'], function () {
    //cate
    Route::get('cate/index', [CateController::class, 'index'])
        ->middleware('userPermission:attendance.cate.index')
        ->name('attendance.cate.index');

    //question
    Route::get('question/index/{cate}', [QuestionController::class, 'index'])
        ->middleware('userPermission:attendance.question.index')
        ->name('attendance.question.index');

    Route::get('question/show/{question}', [QuestionController::class, 'show'])
        ->middleware('userPermission:attendance.question.show')
        ->name('attendance.question.show');

    Route::post('question/pause/{question}', [QuestionController::class, 'pause'])
        ->middleware('userPermission:attendance.question.show')
        ->name('attendance.question.pause');

    Route::get('question/close/{question}', [QuestionController::class, 'close'])
        ->middleware('userPermission:attendance.question.close')
        ->name('attendance.question.close');

    //answer
    Route::get('question/answer/index/{question}', [AnswerController::class, 'questionAnswerIndex'])
        ->middleware('userPermission:attendance.question.answer.index')
        ->name('attendance.question.answer.index');

    //answer
    Route::get('roundplay/answer/index', [AnswerController::class, 'roundplayAnswerIndex'])
        ->middleware('userPermission:attendance.roundplay.answer.index')
        ->name('attendance.roundplay.answer.index');

    //answer
    Route::get('roundplay/result', [RoundplayController::class, 'roundplayResult'])
        ->middleware('userPermission:attendance.roundplay.result')
        ->name('attendance.roundplay.result');

    Route::post('roundplay/update_mark', [RoundplayController::class, 'updateMark'])
        ->middleware('userPermission:attendance.roundplay.result')
        ->name('attendance.roundplay.update_mark');
});


Route::get('attendance_dashboard', [ProfileController::class, 'attendanceDashboard'])
    ->middleware(['auth', 'attendance'])
    ->name('attendance_dashboard');

Route::post('/attendance/send-answer', [ProfileController::class, 'sendAnswer'])
    ->middleware('auth')
    ->name('attendance.sendAnswer');

Route::get('/api/getOpenQuestion', [ProfileController::class, 'getOpenQuestion'])
    ->middleware('auth')
    ->name('api.getOpenQuestion');





require __DIR__ . '/auth.php';
require __DIR__ . '/remote.php';


/*
|--------------------------------------------------------------------------
| 
|--------------------------------------------------------------------------
*/

Route::get('join', [TeamRegistrationController::class, 'create'])->name('team.register.create');
Route::post('join', [TeamRegistrationController::class, 'store'])->name('team.register.store');

Route::middleware(['auth:web', 'admin'])->group(function () {
    Route::get('admin/account', [ProfileController::class, 'editAdminAccount'])->name('admin.account.edit');
    Route::put('admin/account', [ProfileController::class, 'updateAdminAccount'])->name('admin.account.update');
});

Route::middleware(['auth'])->group(function () {
    Route::get('admin/team-registrations', [TeamRegistrationController::class, 'adminIndex'])->name('admin.team_registrations.index');
    Route::post('admin/team-registrations/toggle-status', [TeamRegistrationController::class, 'toggleStatus'])->name('admin.team_registrations.toggle_status');
    Route::post('admin/team-registrations/announcement', [TeamRegistrationController::class, 'updateAnnouncement'])->name('admin.team_registrations.announcement');
    Route::delete('admin/team-registrations/{teamRegistration}', [TeamRegistrationController::class, 'destroy'])->name('admin.team_registrations.destroy');

    Route::get('admin/role/index', [PermissionController::class, 'roleIndex'])->name('admin.role.index');

    Route::get('admin/role_permission/{role}', [PermissionController::class, 'rolePermission'])->name('admin.role_permission');

    Route::post('admin/role_permission/store/{role}', [PermissionController::class, 'rolePermissionStore'])->name('admin.role_permission.store');
});
