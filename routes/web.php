<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\ClassmeetFlowController;
use App\Http\Controllers\ClassmeetRegistrationMonitoringController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeroomController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecycleBinController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SidebarAccessController;
use App\Http\Controllers\StudentRegistrationController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('home') : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::get('/home', [DashboardController::class, 'index'])->middleware('sidebar_access:dashboard')->name('home');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/events', [EventController::class, 'index'])->middleware('sidebar_access:events')->name('events.index');
    Route::get('/events/export-xlsx', [EventController::class, 'exportXlsx'])->middleware(['role:superadmin,admin', 'sidebar_access:events'])->name('events.export.xlsx');
    Route::post('/events/import-xlsx', [EventController::class, 'importXlsx'])->middleware(['role:superadmin,admin', 'sidebar_access:events'])->name('events.import.xlsx');
    Route::post('/events', [EventController::class, 'store'])->middleware(['role:superadmin,admin', 'sidebar_access:events'])->name('events.store');
    Route::put('/events/{event}', [EventController::class, 'update'])->middleware(['role:superadmin,admin', 'sidebar_access:events'])->name('events.update');
    Route::delete('/events/{event}', [EventController::class, 'destroy'])->middleware(['role:superadmin,admin', 'sidebar_access:events'])->name('events.destroy');
    Route::get('/classmeet-flow', [ClassmeetFlowController::class, 'index'])->middleware(['role:superadmin,admin', 'sidebar_access:classmeet_flow'])->name('classmeet-flow.index');
    Route::get('/classmeetflow', [ClassmeetFlowController::class, 'index'])->middleware(['role:superadmin,admin', 'sidebar_access:classmeet_flow'])->name('classmeetflow.index');
    Route::post('/classmeet-flow', [ClassmeetFlowController::class, 'store'])->middleware(['role:superadmin,admin', 'sidebar_access:classmeet_flow'])->name('classmeet-flow.store');
    Route::put('/classmeet-flow/{classmeet}', [ClassmeetFlowController::class, 'update'])->middleware(['role:superadmin,admin', 'sidebar_access:classmeet_flow'])->name('classmeet-flow.update');
    Route::delete('/classmeet-flow/{classmeet}', [ClassmeetFlowController::class, 'destroy'])->middleware(['role:superadmin,admin', 'sidebar_access:classmeet_flow'])->name('classmeet-flow.destroy');
    Route::post('/classmeet-flow/{classmeet}/assign-day', [ClassmeetFlowController::class, 'assignEventDay'])->middleware(['role:superadmin,admin', 'sidebar_access:classmeet_flow'])->name('classmeet-flow.assign-day');
    Route::get('/classmeet-monitoring', [ClassmeetRegistrationMonitoringController::class, 'index'])->middleware(['role:superadmin,admin', 'sidebar_access:classmeet_monitoring'])->name('classmeet-monitoring.index');

    Route::get('/users', [UserController::class, 'index'])->middleware(['role:superadmin,admin', 'sidebar_access:users'])->name('users.index');
    Route::get('/users/export-xlsx', [UserController::class, 'exportXlsx'])->middleware(['role:superadmin,admin', 'sidebar_access:users'])->name('users.export.xlsx');
    Route::get('/users/classes/export-xlsx', [UserController::class, 'exportClassesXlsx'])->middleware(['role:superadmin,admin', 'sidebar_access:users'])->name('users.classes.export.xlsx');
    Route::post('/users/classes/import-xlsx', [UserController::class, 'importClassesXlsx'])->middleware(['role:superadmin,admin', 'sidebar_access:users'])->name('users.classes.import.xlsx');
    Route::post('/users/import-xlsx', [UserController::class, 'importXlsx'])->middleware(['role:superadmin,admin', 'sidebar_access:users'])->name('users.import.xlsx');
    Route::post('/users', [UserController::class, 'store'])->middleware(['role:superadmin,admin', 'sidebar_access:users'])->name('users.store');
    Route::post('/users/classes', [UserController::class, 'storeClass'])->middleware(['role:superadmin,admin', 'sidebar_access:users'])->name('users.classes.store');
    Route::patch('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->middleware(['role:superadmin,admin', 'sidebar_access:users'])->name('users.reset-password');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->middleware(['role:superadmin,admin', 'sidebar_access:users'])->name('users.destroy');

    Route::get('/settings', [SettingController::class, 'index'])->middleware(['role:superadmin', 'sidebar_access:settings'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'update'])->middleware(['role:superadmin', 'sidebar_access:settings'])->name('settings.update');

    Route::get('/backup', [BackupController::class, 'index'])->middleware(['role:superadmin', 'sidebar_access:backup'])->name('backup.index');
    Route::get('/activity-log', [BackupController::class, 'activityLog'])->middleware('sidebar_access:activity_log')->name('activity-log.index');
    Route::get('/recycle-bin', [RecycleBinController::class, 'index'])->middleware(['role:superadmin', 'sidebar_access:recycle_bin'])->name('recycle-bin.index');
    Route::post('/recycle-bin/{classmeet}/restore', [RecycleBinController::class, 'restore'])->middleware(['role:superadmin', 'sidebar_access:recycle_bin'])->name('recycle-bin.restore');
    Route::delete('/recycle-bin/{classmeet}/force-delete', [RecycleBinController::class, 'forceDelete'])->middleware(['role:superadmin', 'sidebar_access:recycle_bin'])->name('recycle-bin.force-delete');
    Route::post('/recycle-bin/event/{event}/restore', [RecycleBinController::class, 'restoreEvent'])->middleware(['role:superadmin', 'sidebar_access:recycle_bin'])->name('recycle-bin.event.restore');
    Route::delete('/recycle-bin/event/{event}/force-delete', [RecycleBinController::class, 'forceDeleteEvent'])->middleware(['role:superadmin', 'sidebar_access:recycle_bin'])->name('recycle-bin.event.force-delete');
    Route::post('/backup/export', [BackupController::class, 'export'])->middleware(['role:superadmin', 'sidebar_access:backup'])->name('backup.export');
    Route::post('/backup/import', [BackupController::class, 'import'])->middleware(['role:superadmin', 'sidebar_access:backup'])->name('backup.import');
    Route::get('/sidebar-access', [SidebarAccessController::class, 'index'])->middleware(['role:superadmin', 'sidebar_access:sidebar_access'])->name('sidebar-access.index');
    Route::post('/sidebar-access', [SidebarAccessController::class, 'update'])->middleware(['role:superadmin', 'sidebar_access:sidebar_access'])->name('sidebar-access.update');

    Route::get('/student/events', [StudentRegistrationController::class, 'index'])->middleware(['role:student', 'sidebar_access:student_registrations'])->name('student.events');
    Route::post('/student/events/{event}/register', [StudentRegistrationController::class, 'register'])->middleware(['role:student', 'sidebar_access:student_registrations'])->name('student.events.register');
    Route::delete('/student/events/{event}/register', [StudentRegistrationController::class, 'unregister'])->middleware(['role:student', 'sidebar_access:student_registrations'])->name('student.events.unregister');

    Route::get('/homeroom/students', [HomeroomController::class, 'index'])->middleware(['role:homeroom_teacher', 'sidebar_access:homeroom_students'])->name('homeroom.students');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
