<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\StatisticController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\DamageReportController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\PasswordResetController;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FeatureController;

Route::get('/features', [FeatureController::class, 'index'])->name('features');
Route::get('/', function () {
    return redirect('/home');
});

Route::group(['middleware' => 'web'], function () {
    Route::post('/lang/switch', [LanguageController::class, 'switchLanguage'])->name('change-language');
    Route::get('/translations/{locale}', [LanguageController::class, 'getTranslations'])->name('translations.get');
    Route::get('/lang/current', [LanguageController::class, 'getCurrentLanguage'])->name('get-current-language');

    Route::group([], function () {
        Route::get('/home', [HomeController::class, 'index'])->name('home');

        Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [LoginController::class, 'login'])->name('login.post');
        Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
        Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.post');
        Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

        Route::get('/forgot-password', [PasswordResetController::class, 'showForgotPasswordForm'])->name('password.request');
        Route::post('/forgot-password', [PasswordResetController::class, 'sendResetCode'])->name('password.sms');
        Route::get('/reset-password', [PasswordResetController::class, 'showResetForm'])->name('password.reset.form');
        Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('password.reset.store');

        Route::middleware('auth')->group(function () {
            Route::get('/dashboard/user', [DashboardController::class, 'userDashboard'])->name('dashboard.user');
            Route::get('/dashboard/admin', [DashboardController::class, 'adminDashboard'])->name('dashboard.admin');
            Route::get('/dashboard/stakeholder', [DashboardController::class, 'stakeholderDashboard'])->name('dashboard.stakeholder');

            Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
            Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
            Route::patch('/password', [ProfileController::class, 'updatePassword'])->name('password.update');

            Route::get('/requests', [RequestController::class, 'index'])->name('requests.index');
            Route::get('/requests/{request_id}', [RequestController::class, 'show'])->name('requests.show');
            Route::get('/requests/{request_id}/edit', [RequestController::class, 'edit'])->name('requests.edit');
            Route::put('/requests/{request_id}', [RequestController::class, 'update'])->name('requests.update');
            Route::post('/requests/approve-all', [RequestController::class, 'approveAll'])->name('requests.approve-all');
            Route::post('/requests', [RequestController::class, 'store'])->name('requests.store');
            Route::delete('/requests/{request_id}', [RequestController::class, 'destroy'])->name('requests.destroy');
            Route::post('/admin/clear-all-requests', [RequestController::class, 'deleteAll'])->name('requests.clear-all');
            Route::get('/users', [UserController::class, 'index'])->name('users.index');
            Route::post('/users/update-role', [UserController::class, 'updateRole'])->name('users.update-role');
            Route::get('/users/{user}/show', [UserController::class, 'show'])->name('users.show');
            Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
            Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
            Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

            Route::get('/reports', [DamageReportController::class, 'index'])->name('reports.index');
            Route::get('/reports/create', [DamageReportController::class, 'create'])->name('reports.create');
            Route::post('/reports/store', [DamageReportController::class, 'store'])->name('reports.store');
            Route::get('/get-sectors/{categoryId}', [DamageReportController::class, 'getSectors'])->name('get.sectors');
            Route::get('/get-facilities/{sectorId}', [DamageReportController::class, 'getFacilities'])->name('get.facilities');

            Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
            Route::get('/notifications/count', [NotificationController::class, 'count'])->name('notifications.count');
            Route::get('/notifications/all', [NotificationController::class, 'all'])->name('notifications.all');
            Route::post('/notifications/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
            Route::post('/notifications/read/all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read.all');
            Route::post('/notifications/delete-all', [NotificationController::class, 'deleteAll'])->name('notifications.delete-all');
            Route::post('/admin/requests/{requestId}/status', [AdminController::class, 'updateStatus'])->name('admin.requests.updateStatus');

        });

        Route::get('/statistics', [StatisticController::class, 'index'])->name('statistics');
        Route::get('/support', [SupportController::class, 'index'])->name('support');
        Route::post('/support/submit', [SupportController::class, 'submit'])->name('support.submit');

        Route::post('/statistics/filter', [StatisticController::class, 'filter'])->name('statistics.filter');
        Route::post('/statistics/export/excel', [StatisticController::class, 'exportExcel'])->name('statistics.export.excel');
        Route::post('/statistics/export-csv', [StatisticController::class, 'exportCsv'])->name('statistics.export.csv');
        Route::post('/statistics/export/pdf', [StatisticController::class, 'exportPdf'])->name('statistics.export.pdf');

        Route::prefix('password')->group(function () {
            Route::get('forgot', [PasswordResetController::class, 'showForgotForm'])->name('password.forgot');
            Route::post('forgot', [PasswordResetController::class, 'sendResetCode'])->name('password.sendSms');
            Route::get('verify', [PasswordResetController::class, 'showVerifyForm'])->name('password.verifyForm');
            Route::post('verify', [PasswordResetController::class, 'verifyCode'])->name('password.verify');
            Route::get('reset', [PasswordResetController::class, 'showResetForm'])->name('password.resetForm');
            Route::post('reset', [PasswordResetController::class, 'resetPassword'])->name('password.reset');
            Route::get('debug', [PasswordResetController::class, 'debugPage'])->name('password.debug');
            Route::get('clear-codes', [PasswordResetController::class, 'clearCodes'])->name('password.clearCodes');
        });

        if (app()->environment('local')) {
            Route::get('/dev', function () {
                return redirect()->route('password.debug');
            });
        }

    });
});