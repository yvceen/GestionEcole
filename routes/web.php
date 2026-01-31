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
use App\Http\Controllers\Admin\TeacherPedagogyController;
use App\Http\Controllers\Admin\SubjectController;

// Super admin controllers
use App\Http\Controllers\SuperAdmin\DashboardController as SuperDashboardController;
use App\Http\Controllers\SuperAdmin\SchoolController as SuperSchoolController;

// Parent controllers
use App\Http\Controllers\Parent\DashboardController as ParentDashboardController;
use App\Http\Controllers\Parent\CoursesController as ParentCoursesController;
use App\Http\Controllers\Parent\HomeworksController as ParentHomeworksController;

// Teacher controllers
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboardController;
use App\Http\Controllers\Teacher\CourseController as TeacherCourseController;
use App\Http\Controllers\Teacher\HomeworkController as TeacherHomeworkController;
use App\Http\Controllers\Teacher\AssessmentsController as TeacherAssessmentsController;
use App\Http\Controllers\Teacher\GradesController as TeacherGradesController;
use App\Http\Controllers\Teacher\AttendanceController as TeacherAttendanceController;

// Director controllers
use App\Http\Controllers\Director\DashboardController as DirectorDashboardController;
use App\Http\Controllers\Director\MonitoringController as DirectorMonitoringController;
use App\Http\Controllers\Director\TeachersController as DirectorTeachersController;
use App\Http\Controllers\Director\StudentsController as DirectorStudentsController;
use App\Http\Controllers\Director\ParentsController as DirectorParentsController;
use App\Http\Controllers\Director\ExportsController as DirectorExportsController;

use App\Http\Controllers\Director\ResultsController as DirectorResultsController;
use App\Http\Controllers\Director\StudentFicheController as DirectorStudentFicheController;
use App\Http\Controllers\Director\SupportController as DirectorSupportController;
use App\Http\Controllers\Director\CouncilController as DirectorCouncilController;
use App\Http\Controllers\Director\ReportsController as DirectorReportsController;

// Director middleware
use App\Http\Middleware\DirectorOnly;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    // ✅ بعد login ما يرجعش للـ landing
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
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
        'director'    => redirect()->route('director.dashboard'),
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
    if (!in_array($locale, ['en', 'fr', 'ar'])) abort(400);
    session(['locale' => $locale]);
    return back();
})->name('lang.switch');

/*
|--------------------------------------------------------------------------
| Authenticated (common)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile',   [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile',[ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| ADMIN (School Admin)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->middleware(['auth', 'admin'])
    ->name('admin.')
    ->group(function () {

        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Structure
        Route::get('/structure', [StructureController::class, 'index'])->name('structure.index');

        Route::post('/structure/levels', [StructureController::class, 'storeLevel'])->name('structure.levels.store');
        Route::put('/structure/levels/{level}', [StructureController::class, 'updateLevel'])->name('structure.levels.update');
        Route::delete('/structure/levels/{level}', [StructureController::class, 'destroyLevel'])->name('structure.levels.destroy');

        Route::post('/structure/classrooms', [StructureController::class, 'storeClassroom'])->name('structure.classrooms.store');
        Route::put('/structure/classrooms/{classroom}', [StructureController::class, 'updateClassroom'])->name('structure.classrooms.update');
        Route::delete('/structure/classrooms/{classroom}', [StructureController::class, 'destroyClassroom'])->name('structure.classrooms.destroy');

        Route::get('/structure/classrooms/{classroom}', [StructureController::class, 'showClassroom'])->name('structure.classrooms.show');

        // Students
        Route::resource('students', StudentController::class)->except(['show']);
        Route::get('/students/suggest', [StudentController::class, 'suggest'])->name('students.suggest');

        Route::get('/students/{student}/fees', [StudentFeePlanController::class, 'edit'])->name('students.fees.edit');
        Route::put('/students/{student}/fees', [StudentFeePlanController::class, 'update'])->name('students.fees.update');

        // Finance
        Route::get('/finance', [FinanceController::class, 'index'])->name('finance.index');
        Route::get('/finance/payments/create', [FinanceController::class, 'createPayment'])->name('finance.payments.create');
        Route::post('/finance/payments', [FinanceController::class, 'storePayment'])->name('finance.payments.store');
        Route::get('/finance/receipts/{receipt}', [FinanceController::class, 'showReceipt'])->name('finance.receipts.show');

        Route::get('/finance/suggest', [FinanceController::class, 'suggest'])->name('finance.suggest');
        Route::get('/finance/unpaid', [FinanceController::class, 'unpaid'])->name('finance.unpaid');
        Route::get('/finance/statement/print', [FinanceController::class, 'printStatement'])->name('finance.statement.print');

        Route::get('/parents/{parent}/students', [FinanceController::class, 'parentStudents'])->name('parents.students');
        Route::get('/parents/{parent}/students-with-fees', [FinanceController::class, 'parentStudentsWithFees'])
            ->name('parents.students_with_fees');

        // Users
        Route::resource('users', UserController::class)->except(['show']);
        Route::get('/users/suggest', [UserController::class, 'suggest'])->name('users.suggest');
        Route::get('/users/suggest-parents', [UserController::class, 'suggestParents'])->name('users.suggest_parents');

        // ✅ Matières (Subjects) CRUD
        Route::resource('subjects', SubjectController::class)->except(['show']);

        // ✅ Pédagogie enseignants
        Route::get('/teachers/pedagogy', [TeacherPedagogyController::class, 'index'])->name('teachers.pedagogy');

        // ✅ الأساس: PUT (كيوافق @method('PUT'))
        Route::put('/teachers/{teacher}/pedagogy', [TeacherPedagogyController::class, 'update'])->name('teachers.pedagogy.update');

        // ✅ fallback: POST باش ما يتكسر والو إذا شي view قديم كيدير POST
        Route::post('/teachers/{teacher}/pedagogy', [TeacherPedagogyController::class, 'update']);
    });

/*
|--------------------------------------------------------------------------
| SUPER ADMIN
|--------------------------------------------------------------------------
*/
Route::prefix('super')
    ->middleware(['auth', 'super_admin'])
    ->name('super.')
    ->group(function () {

        Route::get('/dashboard', [SuperDashboardController::class, 'index'])->name('dashboard');

        Route::get('/schools/create', [SuperSchoolController::class, 'create'])->name('schools.create');
        Route::post('/schools', [SuperSchoolController::class, 'store'])->name('schools.store');

        Route::get('/schools/{school}/edit', [SuperSchoolController::class, 'edit'])->name('schools.edit');
        Route::put('/schools/{school}', [SuperSchoolController::class, 'update'])->name('schools.update');

        Route::delete('/schools/{school}', [SuperSchoolController::class, 'destroy'])->name('schools.destroy');
    });

/*
|--------------------------------------------------------------------------
| TEACHER
|--------------------------------------------------------------------------
*/
Route::prefix('teacher')
    ->middleware(['auth', 'teacher'])
    ->name('teacher.')
    ->group(function () {

        Route::get('/', [TeacherDashboardController::class, 'index'])->name('dashboard');

        // Courses
        Route::get('/courses', [TeacherCourseController::class, 'index'])->name('courses.index');
        Route::get('/courses/create', [TeacherCourseController::class, 'create'])->name('courses.create');
        Route::post('/courses', [TeacherCourseController::class, 'store'])->name('courses.store');

        // Homeworks
        Route::get('/homeworks', [TeacherHomeworkController::class, 'index'])->name('homeworks.index');
        Route::get('/homeworks/create', [TeacherHomeworkController::class, 'create'])->name('homeworks.create');
        Route::post('/homeworks', [TeacherHomeworkController::class, 'store'])->name('homeworks.store');

        // ✅ New modules
        Route::get('/assessments', [TeacherAssessmentsController::class, 'index'])->name('assessments.index');
        Route::get('/assessments/create', [TeacherAssessmentsController::class, 'create'])->name('assessments.create');
        Route::post('/assessments', [TeacherAssessmentsController::class, 'store'])->name('assessments.store');

        Route::get('/grades', [TeacherGradesController::class, 'index'])->name('grades.index');
        Route::post('/grades', [TeacherGradesController::class, 'store'])->name('grades.store');

        Route::get('/attendance', [TeacherAttendanceController::class, 'index'])->name('attendance.index');
        Route::post('/attendance', [TeacherAttendanceController::class, 'store'])->name('attendance.store');
    });

/*
|--------------------------------------------------------------------------
| PARENT
|--------------------------------------------------------------------------
*/
Route::prefix('parent')
    ->middleware(['auth', 'parent'])
    ->name('parent.')
    ->group(function () {

        Route::get('/', [ParentDashboardController::class, 'index'])->name('dashboard');

        Route::get('/courses', [ParentCoursesController::class, 'index'])->name('courses.index');
        Route::get('/homeworks', [ParentHomeworksController::class, 'index'])->name('homeworks.index');

        Route::get('/courses/attachments/{attachment}', [ParentCoursesController::class, 'download'])
            ->name('courses.attachments.download');

        Route::get('/homeworks/attachments/{attachment}', [ParentHomeworksController::class, 'download'])
            ->name('homeworks.attachments.download');
    });

/*
|--------------------------------------------------------------------------
| DIRECTOR (Pedagogique only)
|--------------------------------------------------------------------------
*/
Route::prefix('director')
    ->middleware(['auth', DirectorOnly::class])
    ->name('director.')
    ->group(function () {

        Route::get('/', [DirectorDashboardController::class, 'index'])->name('dashboard');

        Route::get('/monitoring', [DirectorMonitoringController::class, 'index'])->name('monitoring');

        Route::get('/teachers', [DirectorTeachersController::class, 'index'])->name('teachers.index');
        Route::post('/teachers/{teacher}/toggle', [DirectorTeachersController::class, 'toggleActive'])->name('teachers.toggle');
        Route::post('/teachers/{teacher}/assign', [DirectorTeachersController::class, 'assignClassrooms'])->name('teachers.assign');

        Route::get('/students', [DirectorStudentsController::class, 'index'])->name('students.index');
        Route::get('/students/{student}', [DirectorStudentsController::class, 'show'])->name('students.show');
        Route::post('/students/{student}/notes', [DirectorStudentsController::class, 'storeNote'])->name('students.notes.store');

        Route::get('/parents', [DirectorParentsController::class, 'index'])->name('parents.index');

        Route::get('/exports/monthly.csv', [DirectorExportsController::class, 'monthlyCsv'])->name('exports.monthly_csv');

        // ✅ New modules
        Route::get('/results', [DirectorResultsController::class, 'index'])->name('results.index');
        Route::get('/students/{student}/fiche', [DirectorStudentFicheController::class, 'show'])->name('students.fiche');
        Route::get('/support', [DirectorSupportController::class, 'index'])->name('support.index');

        Route::get('/councils', [DirectorCouncilController::class, 'index'])->name('councils.index');
        Route::get('/councils/create', [DirectorCouncilController::class, 'create'])->name('councils.create');
        Route::post('/councils', [DirectorCouncilController::class, 'store'])->name('councils.store');

        Route::get('/reports', [DirectorReportsController::class, 'index'])->name('reports.index');
        Route::get('/reports/create', [DirectorReportsController::class, 'create'])->name('reports.create');
        Route::post('/reports', [DirectorReportsController::class, 'store'])->name('reports.store');
    });
