
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cookie;

use App\Http\Controllers\PatientController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AppointmentCalendarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DentalStudioController;
use App\Http\Controllers\ToothRecordController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ClinicSettingsController;
use App\Http\Controllers\InvoicePrintController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ProcedureController;
use App\Http\Controllers\TreatmentPlanController;

use App\Http\Controllers\LaboratoryController;
use App\Http\Controllers\LabOrderController;
use App\Http\Controllers\LabInvoiceController;

use App\Models\Clinic;


// ========================================
// Language Switch
// ========================================

Route::get('/language/{locale}', function ($locale) {

    if (!in_array($locale, ['en', 'ar'])) {
        abort(404);
    }

    Session::put('locale', $locale);

    return redirect()->back();

})->name('language.switch');


// ========================================
// Guest Routes
// ========================================

Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');


    // Register
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'register'])
        ->name('register.submit');


    // Save Selected Clinic
    Route::post('/select-clinic', function (\Illuminate\Http\Request $request) {

        $validated = $request->validate([
            'clinic_id' => ['required', 'integer', 'exists:clinics,id'],
        ]);

        $clinic = Clinic::where('is_active', true)
            ->findOrFail($validated['clinic_id']);

        Cookie::queue(cookie(
            'preferred_clinic_id',
            (string) $clinic->id,
            60 * 24 * 365,
            '/',
            null,
            $request->isSecure(),
            true,
            false,
            'lax'
        ));

        return redirect()->route('login');

    })->name('clinic.select.store');

});


// ========================================
// Authenticated Routes
// ========================================

Route::middleware(['auth', 'clinic'])->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    // ========================================
    // Dashboard, Patients and Appointments
    // ========================================

    Route::middleware('role:owner,doctor,secretary,admin')->group(function () {

        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('patients', PatientController::class);

        Route::resource('appointments', AppointmentController::class);

        Route::patch(
            '/appointments/{appointment}/status',
            [AppointmentController::class, 'updateStatus']
        )->name('appointments.update-status');

        Route::get(
            '/appointments-calendar',
            [AppointmentCalendarController::class, 'index']
        )->name('appointments.calendar');

        Route::get(
            '/appointments-available-slots',
            [AppointmentController::class, 'availableSlots']
        )->name('appointments.available-slots');

    });


    // ========================================
    // Dental Studio
    // ========================================

    Route::middleware('role:owner,doctor,admin')->group(function () {

        Route::get(
            '/patients/{patient}/dental-studio',
            [DentalStudioController::class, 'index']
        )->name('patients.dental-studio');

        Route::post(
            '/patients/{patientId}/tooth-records',
            [ToothRecordController::class, 'storeOrUpdate']
        )->name('tooth-records.store');

        // Treatment plan (JSON, used by the Dental Studio popups)
        Route::post(
            '/patients/{patient}/treatment-items',
            [TreatmentPlanController::class, 'store']
        )->name('treatment-items.store');

        Route::patch(
            '/patients/{patient}/treatment-items/{item}',
            [TreatmentPlanController::class, 'update']
        )->name('treatment-items.update');

        Route::delete(
            '/patients/{patient}/treatment-items/{item}',
            [TreatmentPlanController::class, 'destroy']
        )->name('treatment-items.destroy');

        Route::post(
            '/patients/{patient}/treatment-items/{item}/move',
            [TreatmentPlanController::class, 'move']
        )->name('treatment-items.move');

        Route::patch(
            '/patients/{patient}/treatment-steps/{step}',
            [TreatmentPlanController::class, 'updateStep']
        )->name('treatment-steps.update');

    });


    // ========================================
    // Billing, Payments and Receipt Vouchers
    // ========================================

    Route::middleware('role:owner,secretary,admin')->group(function () {

        // Invoices
        Route::resource('invoices', InvoiceController::class);

        // Record Payment
        Route::post(
            '/invoices/{invoice}/payments',
            [PaymentController::class, 'store']
        )->name('invoices.payments.store');

        // Submit Invoice to Jordan tax system (JoFotara)
        Route::post(
            '/invoices/{invoice}/submit-tax',
            [InvoiceController::class, 'submitToTax']
        )->name('invoices.submit-tax');

        // Print Invoice
        Route::get(
            '/invoices/{invoice}/print',
            [InvoicePrintController::class, 'show']
        )->name('invoices.print');


        // ========================================
        // Receipt Vouchers
        // ========================================

        // Receipt list
        Route::get('/receipts', [ReceiptController::class, 'index'])
            ->name('receipts.index');

        // Create manual receipt
        Route::get('/receipts/create', [ReceiptController::class, 'create'])
            ->name('receipts.create');

        // Store manual receipt
        Route::post('/receipts', [ReceiptController::class, 'store'])
            ->name('receipts.store');


        // Manual receipt - Print
        Route::get(
            '/receipts/manual/{id}/print',
            [ReceiptController::class, 'manualPrint']
        )->name('receipts.manual.print');

        // Manual receipt - Show
        Route::get(
            '/receipts/manual/{id}',
            [ReceiptController::class, 'manualShow']
        )->name('receipts.manual.show');


        // Invoice payment receipt - Print
        Route::get(
            '/receipts/{id}/print',
            [ReceiptController::class, 'print']
        )->name('receipts.print');

        // Invoice payment receipt - Show
        Route::get(
            '/receipts/{id}',
            [ReceiptController::class, 'show']
        )->name('receipts.show');

    });


    // ========================================
    // Laboratory Management
    // ========================================

    Route::middleware('role:owner,doctor,secretary,admin')->group(function () {

        Route::resource('laboratories', LaboratoryController::class);

        Route::resource('lab-orders', LabOrderController::class);

        Route::patch(
            '/lab-orders/{id}/status',
            [LabOrderController::class, 'updateStatus']
        )->name('lab-orders.update-status');

    });


    // ========================================
    // Laboratory Invoices
    // ========================================

    Route::middleware('role:owner,secretary,admin')->group(function () {

        Route::resource('lab-invoices', LabInvoiceController::class);

        Route::post(
            '/lab-invoices/{labInvoice}/payments',
            [LabInvoiceController::class, 'storePayment']
        )->name('lab-invoices.payments.store');

        Route::get(
            '/lab-invoices/{labInvoice}/print',
            [LabInvoiceController::class, 'print']
        )->name('lab-invoices.print');

    });


    // ========================================
    // Reports and Analytics
    // ========================================

    Route::middleware('role:owner,secretary,admin')->group(function () {

        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');

    });


    // ========================================
    // Clinic Settings
    // ========================================

    Route::middleware('role:owner,admin')->group(function () {

        Route::get(
            '/clinic-settings',
            [ClinicSettingsController::class, 'edit']
        )->name('clinic-settings.edit');

        Route::put(
            '/clinic-settings',
            [ClinicSettingsController::class, 'update']
        )->name('clinic-settings.update');

        // Treatment catalog: procedures, steps and prices
        Route::get('/procedures', [ProcedureController::class, 'index'])
            ->name('procedures.index');

        Route::post('/procedures', [ProcedureController::class, 'store'])
            ->name('procedures.store');

        Route::put('/procedures/{procedure}', [ProcedureController::class, 'update'])
            ->name('procedures.update');

        Route::delete('/procedures/{procedure}', [ProcedureController::class, 'destroy'])
            ->name('procedures.destroy');

    });


    // ========================================
    // Doctors and Team Management
    // ========================================

    Route::middleware('role:owner,admin')->group(function () {

        Route::resource('doctors', DoctorController::class);

        Route::get('/team', [TeamController::class, 'index'])
            ->name('team.index');

        Route::post('/team', [TeamController::class, 'store'])
            ->name('team.store');

        Route::get('/team/{user}/edit', [TeamController::class, 'edit'])
            ->name('team.edit');

        Route::put('/team/{user}', [TeamController::class, 'update'])
            ->name('team.update');

        Route::patch(
            '/team/{user}/toggle-status',
            [TeamController::class, 'toggleStatus']
        )->name('team.toggle-status');

        Route::delete('/team/{user}', [TeamController::class, 'destroy'])
            ->name('team.destroy');

    });


    // ========================================
    // Inventory
    // ========================================

    Route::get('/inventory', [InventoryController::class, 'index'])
        ->name('inventory.index');

    Route::post('/inventory', [InventoryController::class, 'store'])
        ->name('inventory.store');

    Route::put('/inventory/{tool}', [InventoryController::class, 'update'])
        ->name('inventory.update');

    Route::delete('/inventory/{tool}', [InventoryController::class, 'destroy'])
        ->name('inventory.destroy');

    Route::post(
        '/patients/{patient}/tool-usages',
        [InventoryController::class, 'storeUsage']
    )->name('patients.tool-usages.store');

});
