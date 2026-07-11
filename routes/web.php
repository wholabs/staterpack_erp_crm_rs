<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PolyclinicController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\VisitController;
use App\Http\Controllers\MedicalRecordController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\MedicineStockController;
use App\Http\Controllers\BillController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\FollowUpController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware(['role:admin|staff'])->group(function () {
        Route::resource('patients', PatientController::class);
    });

    Route::middleware(['role:admin'])->group(function () {
        Route::resource('doctors', DoctorController::class);
        Route::resource('polyclinics', PolyclinicController::class);
    });

    Route::middleware(['role:admin|doctor|staff'])->group(function () {
        Route::resource('schedules', ScheduleController::class);
        Route::resource('visits', VisitController::class);
        Route::patch('visits/{visit}/status', [VisitController::class, 'updateStatus'])->name('visits.update-status');
        Route::get('visits/{visit}/medical-record/create', [MedicalRecordController::class, 'create'])->name('medical-records.create');
        Route::post('visits/{visit}/medical-record', [MedicalRecordController::class, 'store'])->name('medical-records.store');
        Route::get('medical-records/{medicalRecord}', [MedicalRecordController::class, 'show'])->name('medical-records.show');
        Route::get('patients/{patient}/history', [PatientController::class, 'history'])->name('patients.history');
    });

    Route::middleware(['role:admin|staff'])->group(function () {
        Route::resource('medicines', MedicineController::class);
        Route::resource('medicine-stocks', MedicineStockController::class)->only(['index', 'create', 'store']);
        Route::resource('bills', BillController::class);
        Route::get('bills/{bill}/pay', [BillController::class, 'payForm'])->name('bills.pay-form');
        Route::post('bills/{bill}/pay', [BillController::class, 'processPayment'])->name('bills.pay');
    });

    Route::middleware(['role:admin'])->group(function () {
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/visits', [ReportController::class, 'visits'])->name('reports.visits');
        Route::get('reports/revenue', [ReportController::class, 'revenue'])->name('reports.revenue');
        Route::get('reports/medicines', [ReportController::class, 'medicines'])->name('reports.medicines');
    });

    Route::middleware(['role:admin|doctor|staff'])->group(function () {
        Route::resource('follow-ups', FollowUpController::class);
        Route::resource('feedbacks', FeedbackController::class)->only(['index', 'show']);
    });
});

require __DIR__.'/auth.php';
