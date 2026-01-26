<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

// Admin controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\StructureController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\StudentFeePlanController;
use App\Http\Controllers\Admin\FinanceController;
use App\Http\Controllers\Admin\UserController;

// Super admin controllers
use App\Http\Controllers\SuperAdmin\DashboardController as SuperDashboardController;
use App\Http\Controllers\SuperAdmin\SchoolController as SuperSchoolController;

// Parent controllers
use App\Http\Controllers\Parent\DashboardController as ParentDashboardController;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| After login redirect
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $user = auth()->user();
    if (!$user) return redirect('/');

    return match ($user->role) {
        'super_admin' => redirect()->route('super.dashboard'),
        'admin'       => redirect()->route('admin.dashboard'),
        'teacher'     => redirect()->route('teacher.dashboard'),
        'parent'      => redirect()->route('parent.dashboard'),
        default       => redirect('/'),
    };
})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| Language
|--------------------------------------------------------------------------
*/
Route::get('/lang/{locale}', function ($locale) {
    if (!in_array($locale, ['en','fr','ar'])) abort(400);
    session(['locale' => $locale]);
    return back();
})->name('lang.switch');

/*
|--------------------------------------------------------------------------
| Authenticated (common)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile',  [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',[ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile',[ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| TEACHER (placeholder for now)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    // for now you can keep this view, later change to controller + middleware teacher
    Route::view('/teacher', 'teacher.dashboard')->name('teacher.dashboard');
});

/*
|--------------------------------------------------------------------------
| ADMIN (School Admin)  ✅ protected by 'admin' middleware
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->middleware(['auth', 'admin'])   // ✅ هنا الحل: parent مايدخلش admin
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        /*
        | Structure scolaire
        */
        Route::get('/structure', [StructureController::class, 'index'])->name('structure.index');

        Route::post('/structure/levels', [StructureController::class, 'storeLevel'])->name('structure.levels.store');
        Route::put('/structure/levels/{level}', [StructureController::class, 'updateLevel'])->name('structure.levels.update');
        Route::delete('/structure/levels/{level}', [StructureController::class, 'destroyLevel'])->name('structure.levels.destroy');

        Route::post('/structure/classrooms', [StructureController::class, 'storeClassroom'])->name('structure.classrooms.store');
        Route::put('/structure/classrooms/{classroom}', [StructureController::class, 'updateClassroom'])->name('structure.classrooms.update');
        Route::delete('/structure/classrooms/{classroom}', [StructureController::class, 'destroyClassroom'])->name('structure.classrooms.destroy');

        Route::get('/structure/classrooms/{classroom}', [StructureController::class, 'showClassroom'])->name('structure.classrooms.show');

        /*
        | Students
        */
        Route::resource('students', StudentController::class)->except(['show']);
        Route::get('/students/suggest', [StudentController::class, 'suggest'])->name('students.suggest');

        Route::get('/students/{student}/fees', [StudentFeePlanController::class, 'edit'])->name('students.fees.edit');
        Route::put('/students/{student}/fees', [StudentFeePlanController::class, 'update'])->name('students.fees.update');

        /*
        | Finance
        */
        Route::get('/finance', [FinanceController::class, 'index'])->name('finance.index');
        Route::get('/finance/payments/create', [FinanceController::class, 'createPayment'])->name('finance.payments.create');
        Route::post('/finance/payments', [FinanceController::class, 'storePayment'])->name('finance.payments.store');
        Route::get('/finance/receipts/{receipt}', [FinanceController::class, 'showReceipt'])->name('finance.receipts.show');

        // AJAX
        Route::get('/finance/suggest', [FinanceController::class, 'suggest'])->name('finance.suggest');
        Route::get('/finance/unpaid', [FinanceController::class, 'unpaid'])->name('finance.unpaid');
        Route::get('/finance/statement/print', [FinanceController::class, 'printStatement'])->name('finance.statement.print');

        // Needed by create-payment
        Route::get('/parents/{parent}/students', [FinanceController::class, 'parentStudents'])->name('parents.students');

        // optional
        Route::get('/parents/{parent}/students-with-fees', [FinanceController::class, 'parentStudentsWithFees'])
            ->name('parents.students_with_fees');

        /*
        | Users
        */
        Route::resource('users', UserController::class)->except(['show']);
        Route::get('/users/suggest', [UserController::class, 'suggest'])->name('users.suggest');
        Route::get('/users/suggest-parents', [UserController::class, 'suggestParents'])->name('users.suggest_parents');
    });

/*
|--------------------------------------------------------------------------
| SUPER ADMIN
|--------------------------------------------------------------------------
*/
Route::prefix('super')
    ->middleware(['auth','super_admin'])
    ->name('super.')
    ->group(function () {

        Route::get('/dashboard', [SuperDashboardController::class, 'index'])->name('dashboard');

        Route::get('/schools/create', [SuperSchoolController::class, 'create'])->name('schools.create');
        Route::post('/schools', [SuperSchoolController::class, 'store'])->name('schools.store');
    });

/*
|--------------------------------------------------------------------------
| PARENT ✅
|--------------------------------------------------------------------------
*/
Route::prefix('parent')
    ->middleware(['auth','parent']) // ✅ parent only
    ->name('parent.')
    ->group(function () {
        Route::get('/', [ParentDashboardController::class, 'index'])->name('dashboard');
    });
