<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ApplicantApplicationController;
use App\Http\Controllers\ApplicantPortalController;
use App\Http\Controllers\ApplicantPwaController;
use App\Http\Controllers\Auth\ApplicantLoginController;
use App\Http\Controllers\Auth\ApplicantRegistrationController;
use App\Http\Controllers\Auth\PersonnelLoginController;
use App\Http\Controllers\DocumentDownloadController;
use App\Http\Controllers\PasswordChangeController;
use App\Http\Controllers\PersonnelApplicantPasswordController;
use App\Http\Controllers\PersonnelApplicationController;
use App\Http\Controllers\PersonnelApplicationDocumentController;
use App\Http\Controllers\PersonnelApplicationReviewController;
use App\Http\Controllers\PersonnelApplicationStatusController;
use App\Http\Controllers\PersonnelCaseAssignmentController;
use App\Http\Controllers\PersonnelDashboardController;
use App\Http\Controllers\PersonnelReportController;
use App\Http\Controllers\SupervisorDashboardController;
use App\Http\Controllers\SupervisorReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('applicant.login'));

// Password change
Route::middleware(['auth:personnel,applicant'])->group(function () {
    Route::get('/change-password', [PasswordChangeController::class, 'edit'])
        ->name('password.change.edit');

    Route::post('/change-password', [PasswordChangeController::class, 'update'])
        ->name('password.change.update');
});

// Applicant authentication
Route::get('/applicant/login', [ApplicantLoginController::class, 'create'])
    ->name('applicant.login');

Route::post('/applicant/login', [ApplicantLoginController::class, 'store'])
    ->name('applicant.login.store');

Route::post('/applicant/logout', [ApplicantLoginController::class, 'destroy'])
    ->name('applicant.logout');

Route::get('/applicant/register', [ApplicantRegistrationController::class, 'create'])
    ->name('applicant.register');

Route::post('/applicant/register', [ApplicantRegistrationController::class, 'store'])
    ->name('applicant.register.store');

// Applicant portal
Route::middleware(['auth:applicant', 'password.change'])->group(function () {
    Route::get('/applicant/portal', [ApplicantPortalController::class, 'index'])
        ->name('applicant.portal');

    Route::get('/applicant/application/create', [ApplicantApplicationController::class, 'create'])
        ->name('applicant.application.create');

    Route::post('/applicant/application', [ApplicantApplicationController::class, 'store'])
        ->name('applicant.application.store');

    Route::post('/applicant/application/{application}/confirm-assistance', [ApplicantApplicationController::class, 'confirmAssistance'])->name('applicant.application.confirm-assistance');

    Route::get('/applicant/application/{application}/compliance', [ApplicantApplicationController::class, 'compliance'])
        ->name('applicant.application.compliance');

    Route::post('/applicant/application/{application}/compliance', [ApplicantApplicationController::class, 'submitCompliance'])
        ->name('applicant.application.compliance.submit');

    Route::get('/applicant/application/receipt', [ApplicantApplicationController::class, 'receipt'])
        ->name('applicant.application.receipt');

    Route::get('/applicant/application/reapply', [ApplicantApplicationController::class, 'reapply'])
        ->name('applicant.application.reapply');

    Route::get('/applicant/notifications', [ApplicantPwaController::class, 'notifications'])
        ->name('applicant.notifications');

    Route::get('/applicant/requirements', [ApplicantPwaController::class, 'requirements'])
        ->name('applicant.requirements');

    Route::get('/applicant/status', [ApplicantPwaController::class, 'status'])
        ->name('applicant.status');

    Route::get('/applicant/reapplication-eligibility', [ApplicantPwaController::class, 'reapplicationEligibility'])
        ->name('applicant.reapplication');
});

// Private document preview and downloads
Route::get('/documents/{document}/preview', [DocumentDownloadController::class, 'preview'])
    ->middleware(['auth:personnel,applicant', 'password.change'])
    ->name('documents.preview');

Route::get('/documents/{document}/download', [DocumentDownloadController::class, 'show'])
    ->middleware(['auth:personnel,applicant', 'password.change'])
    ->name('documents.download');

// Personnel authentication
Route::get('/personnel/login', [PersonnelLoginController::class, 'create'])
    ->name('personnel.login');

Route::post('/personnel/login', [PersonnelLoginController::class, 'store'])
    ->name('personnel.login.store');

// Personnel, supervisor and authorized staff routes
Route::middleware(['personnel', 'password.change'])->group(function () {

    // Regular personnel dashboard
    Route::get('/personnel/dashboard', [PersonnelDashboardController::class, 'index'])
        ->name('personnel.dashboard');

    // Supervisor dashboard and reports
    Route::get('/supervisor/dashboard', [
        \App\Http\Controllers\SupervisorDashboardController::class,
        'index',
    ])->name('supervisor.dashboard');

    Route::get('/supervisor/reports', [
        SupervisorReportController::class,
        'index',
    ])->name('supervisor.reports');

    Route::get('/supervisor/reports/export.csv', [
        SupervisorReportController::class,
        'export',
    ])->name('supervisor.reports.export');

    // Applications
    Route::get('/personnel/applications/walk-in/create', [PersonnelApplicationController::class, 'createWalkIn'])->name('personnel.applications.walk-in.create');
    Route::post('/personnel/applications/walk-in', [PersonnelApplicationController::class, 'storeWalkIn'])->name('personnel.applications.walk-in.store');

    Route::get('/personnel/applications', [PersonnelApplicationController::class, 'index'])
        ->name('personnel.applications.index');

    Route::get('/personnel/applications/{application}', [PersonnelApplicationReviewController::class, 'show'])
        ->name('personnel.applications.show');

    Route::get('/personnel/applications/{application}/print-gis', [PersonnelApplicationController::class, 'printGis'])
        ->name('personnel.applications.print-gis');

    Route::post('/personnel/applications/{application}/status', [PersonnelApplicationStatusController::class, 'update'])
        ->name('personnel.applications.status.update');

    Route::post('/personnel/applications/{application}/assistance-confirmation', [PersonnelApplicationStatusController::class, 'correctAssistanceConfirmation'])
        ->name('personnel.applications.assistance-confirmation');

    Route::post('/personnel/applications/{application}/unresolved-case', [PersonnelApplicationStatusController::class, 'updateUnresolvedCase'])
        ->name('personnel.applications.unresolved-case.update');

    Route::post('/personnel/applications/{application}/assignment', [PersonnelCaseAssignmentController::class, 'update'])
        ->name('personnel.applications.assignment.update');

    Route::post('/personnel/applications/{application}/documents/request-additional', [PersonnelApplicationDocumentController::class, 'requestAdditional'])
        ->name('personnel.applications.documents.request-additional');

    Route::post('/personnel/applications/{application}/documents/{document}', [PersonnelApplicationDocumentController::class, 'update'])
        ->name('personnel.applications.documents.update');

    // Workload
    Route::get('/personnel/workload', [PersonnelCaseAssignmentController::class, 'workload'])
        ->name('personnel.workload');

    // Reports
    Route::get('/personnel/reports', [PersonnelReportController::class, 'index'])
        ->name('personnel.reports');

    Route::get('/personnel/reports/export.csv', [PersonnelReportController::class, 'export'])
        ->name('personnel.reports.export');

    // Applicant password reset by authorized personnel
    Route::post(
        '/personnel/applications/{application}/applicant/{user}/reset-password',
        [PersonnelApplicantPasswordController::class, 'reset']
    )->name('personnel.applications.applicant.reset-password');

    // Personnel logout
    Route::post('/personnel/logout', [PersonnelLoginController::class, 'destroy'])
        ->name('personnel.logout');
});

// System administration
Route::middleware(['admin', 'password.change'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        Route::post('/accounts', [AdminController::class, 'storeAccount'])
            ->name('accounts.store');

        Route::patch('/accounts/{user}', [AdminController::class, 'updateAccount'])
            ->name('accounts.update');

        Route::post('/accounts/{user}/active', [AdminController::class, 'setActive'])
            ->name('accounts.active');

        Route::post('/accounts/{user}/reset-password', [AdminController::class, 'resetPersonnelPassword'])
            ->name('accounts.reset-password');
    });
