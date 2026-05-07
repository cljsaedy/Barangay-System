<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    DashboardController,
    ResidentController,
    DocumentController,
    BlotterController,
    HouseholdController,
    BusinessPermitController,
    OfficialController,
    CommitteeController,
    ReportController,
    UserController,
    AuthController
};

/*
|--------------------------------------------------------------------------
| Web Routes - Barangay New Era Management System
|--------------------------------------------------------------------------
*/

// --- Public Authentication ---
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// --- Authenticated Routes ---
Route::middleware(['auth'])->group(function () {

    // ==========================================
    // 1. SHARED ACCESS (Admin, Secretary, Committee)
    // ==========================================
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/excel', [ReportController::class, 'exportExcel'])->name('reports.excel');

    // Resident View Access
    Route::get('/residents', [ResidentController::class, 'index'])->name('residents.index');
    Route::get('/residents/data', [ResidentController::class, 'getResidents'])->name('residents.data');
    Route::get('/residents/stats', [ResidentController::class, 'getStats'])->name('residents.stats');
    Route::get('/residents/show/{id}', [ResidentController::class, 'show'])->name('residents.show');

    // Official View Access
    Route::get('/officials', [OfficialController::class, 'index'])->name('officials.index');
    Route::get('/officials/data', [OfficialController::class, 'getOfficials'])->name('officials.data');

    // Blotter View Access
    Route::get('/blotters', [BlotterController::class, 'index'])->name('blotters.index');
    Route::get('/blotters/data', [BlotterController::class, 'getBlotters'])->name('blotters.data');
    Route::get('/blotters/show/{id}', [BlotterController::class, 'show'])->name('blotters.show');
    Route::get('/blotters/print/{id}', [BlotterController::class, 'print'])->name('blotters.print');

    // Household View Access
    Route::get('/households', [HouseholdController::class, 'index'])->name('households.index');
    Route::get('/households/data', [HouseholdController::class, 'getHouseholds'])->name('households.data');
    Route::get('/households/members/{id}', [HouseholdController::class, 'getMembers'])->name('households.members');

    // Committee Access
    Route::get('/committees', [CommitteeController::class, 'index'])->name('committees.index');
    Route::get('/committees/{id}', [CommitteeController::class, 'show'])->name('committees.show');
    Route::get('/committees/data/{committee_id}', [CommitteeController::class, 'getRecords'])->name('committees.records.data');
    Route::get('/committees/record/show/{id}', [CommitteeController::class, 'showRecord'])->name('committees.records.show');


    // ==========================================
    // 2. MANAGEMENT ACCESS (Admin & Secretary Only)
    // ==========================================
    Route::middleware(['role:Admin,Secretary'])->group(function () {

        // Resident Actions
        Route::post('/residents/store', [ResidentController::class, 'store'])->name('residents.store');
        Route::get('/residents/edit/{id}', [ResidentController::class, 'edit'])->name('residents.edit');

        // Document Issuance
        Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
        Route::get('/documents/data', [DocumentController::class, 'getData'])->name('documents.data');
        Route::post('/documents/store', [DocumentController::class, 'store'])->name('documents.store');
        Route::get('/documents/edit/{id}', [DocumentController::class, 'edit'])->name('documents.edit');
        Route::get('/documents/print/{id}', [DocumentController::class, 'print'])->name('documents.print');

        // Blotter Actions
        Route::post('/blotters/store', [BlotterController::class, 'store'])->name('blotters.store');
        Route::get('/blotters/edit/{id}', [BlotterController::class, 'edit'])->name('blotters.edit');

        // Household Actions
        Route::post('/households/store', [HouseholdController::class, 'store'])->name('households.store');
        Route::get('/households/edit/{id}', [HouseholdController::class, 'edit'])->name('households.edit');
        Route::post('/households/add-member', [HouseholdController::class, 'addMember'])->name('households.add_member');
        Route::delete('/households/remove-member/{id}', [HouseholdController::class, 'removeMember'])->name('households.remove_member');

        // Business Permit Actions
        Route::get('/permits', [BusinessPermitController::class, 'index'])->name('permits.index');
        Route::get('/permits/data', [BusinessPermitController::class, 'getPermits'])->name('permits.data');
        Route::get('/permits/stats', [BusinessPermitController::class, 'getStats'])->name('permits.stats');
        Route::post('/permits/store', [BusinessPermitController::class, 'store'])->name('permits.store');
        Route::get('/permits/edit/{id}', [BusinessPermitController::class, 'edit'])->name('permits.edit');
        Route::post('/permits/renew/{id}', [BusinessPermitController::class, 'renew'])->name('permits.renew');
        Route::get('/permits/print/{id}', [BusinessPermitController::class, 'print'])->name('permits.print');
    });


    // ==========================================
    // 3. ADMIN ONLY ACCESS (Full Deletion & Recovery)
    // ==========================================
    Route::middleware(['role:Admin'])->group(function () {

        // User & Security
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/data', [UserController::class, 'getUsers'])->name('users.data');
        Route::get('/logs/data', [UserController::class, 'getLogs'])->name('logs.data');
        Route::post('/users/store', [UserController::class, 'store'])->name('users.store');
        Route::get('/db/backup', [UserController::class, 'backup'])->name('backup');
        Route::delete('/users/delete/{id}', [UserController::class, 'destroy'])->name('users.destroy');

        // Official Management
        Route::post('/officials/store', [OfficialController::class, 'store'])->name('officials.store');
        Route::get('/officials/edit/{id}', [OfficialController::class, 'edit'])->name('officials.edit');
        Route::get('/officials/trashed', [OfficialController::class, 'getTrashedOfficials'])->name('officials.trashed'); // Fixed
        Route::post('/officials/restore/{id}', [OfficialController::class, 'restore'])->name('officials.restore');
        Route::delete('/officials/force-delete/{id}', [OfficialController::class, 'forceDelete'])->name('officials.force_delete');
        Route::delete('/officials/delete/{id}', [OfficialController::class, 'destroy'])->name('officials.destroy');

        // Resident Trashed Management
        Route::get('/residents/trashed', [ResidentController::class, 'getTrashedResidents'])->name('residents.trashed');
        Route::post('/residents/restore/{id}', [ResidentController::class, 'restore'])->name('residents.restore');
        Route::delete('/residents/force-delete/{id}', [ResidentController::class, 'forceDelete'])->name('residents.force_delete');
        Route::delete('/residents/delete/{id}', [ResidentController::class, 'destroy'])->name('residents.destroy');

        // Document Trashed Management
        Route::get('/documents/trashed', [DocumentController::class, 'getTrashedDocuments'])->name('documents.trashed');
        Route::post('/documents/restore/{id}', [DocumentController::class, 'restore'])->name('documents.restore');
        Route::delete('/documents/force-delete/{id}', [DocumentController::class, 'forceDelete'])->name('documents.force_delete');
        Route::delete('/documents/delete/{id}', [DocumentController::class, 'destroy'])->name('documents.destroy');

        // Blotter Trashed Management
        Route::get('/blotters/trashed', [BlotterController::class, 'getTrashedBlotters'])->name('blotters.trashed');
        Route::post('/blotters/restore/{id}', [BlotterController::class, 'restore'])->name('blotters.restore');
        Route::delete('/blotters/force-delete/{id}', [BlotterController::class, 'forceDelete'])->name('blotters.force_delete');
        Route::delete('/blotters/delete/{id}', [BlotterController::class, 'destroy'])->name('blotters.destroy');

        // Permit Trashed Management
        Route::get('/permits/trashed', [BusinessPermitController::class, 'getTrashedPermits'])->name('permits.trashed');
        Route::post('/permits/restore/{id}', [BusinessPermitController::class, 'restore'])->name('permits.restore');
        Route::delete('/permits/force-delete/{id}', [BusinessPermitController::class, 'forceDelete'])->name('permits.force_delete');
        Route::delete('/permits/delete/{id}', [BusinessPermitController::class, 'destroy'])->name('permits.destroy');

        // Household Delete
        Route::delete('/households/delete/{id}', [HouseholdController::class, 'destroy'])->name('households.destroy');
    });

    // Committee General Actions
    Route::post('/committees/update-chair/{id}', [CommitteeController::class, 'updateChair'])->name('committees.update_chair');
    Route::post('/committees/record/store', [CommitteeController::class, 'storeRecord'])->name('committees.records.store');
    Route::get('/committees/record/edit/{id}', [CommitteeController::class, 'showRecord'])->name('committees.records.edit');
    Route::delete('/committees/record/delete/{id}', [CommitteeController::class, 'destroyRecord'])->name('committees.records.destroy');
});
