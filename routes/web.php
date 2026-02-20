<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\NotificationCenterController;
use App\Http\Controllers\ProfileController;

// ======================
// Admin
// ======================
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\StructureController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\StudentFeePlanController;
use App\Http\Controllers\Admin\FinanceController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ParentFeesController;
use App\Http\Controllers\Admin\TeacherPedagogyController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\MessageController as AdminMessageController;
use App\Http\Controllers\Admin\TransportController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\Admin\RouteController;
use App\Http\Controllers\Admin\TransportAssignmentController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
use App\Http\Controllers\Admin\SchoolLifeController as AdminSchoolLifeController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\HomeworkController as AdminHomeworkController;
use App\Http\Controllers\Admin\TimetableController as AdminTimetableController;
use App\Http\Controllers\Admin\TimetableSettingsController as AdminTimetableSettingsController;

// ======================
// Super Admin
// ======================
use App\Http\Controllers\SuperAdmin\DashboardController as SuperDashboardController;
use App\Http\Controllers\SuperAdmin\SchoolController as SuperSchoolController;

// ======================
// Parent
// ======================
use App\Http\Controllers\Parent\DashboardController as ParentDashboardController;
use App\Http\Controllers\Parent\CoursesController as ParentCoursesController;
use App\Http\Controllers\Parent\HomeworkController as ParentHomeworksController;
use App\Http\Controllers\Parent\MessageController as ParentMessageController;
use App\Http\Controllers\Parent\AppointmentController as ParentAppointmentController;
use App\Http\Controllers\Parent\ChildrenController as ParentChildrenController;
use App\Http\Controllers\Parent\NotificationController as ParentNotificationController;
use App\Http\Controllers\Parent\TimetableController as ParentTimetableController;


// ======================
// Teacher
// ======================
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboardController;
use App\Http\Controllers\Teacher\CourseController as TeacherCourseController;
use App\Http\Controllers\Teacher\HomeworkController as TeacherHomeworkController;
use App\Http\Controllers\Teacher\AssessmentsController as TeacherAssessmentsController;
use App\Http\Controllers\Teacher\GradesController as TeacherGradesController;
use App\Http\Controllers\Teacher\AttendanceController as TeacherAttendanceController;
use App\Http\Controllers\Teacher\MessageController as TeacherMessageController;
use App\Http\Controllers\Teacher\TimetableController as TeacherTimetableController;

// ======================
// Student
// ======================
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\CoursesController as StudentCoursesController;
use App\Http\Controllers\Student\HomeworksController as StudentHomeworksController;
use App\Http\Controllers\Student\TimetableController as StudentTimetableController;

// ======================
// Director
// ======================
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
use App\Http\Controllers\Director\MessageController as DirectorMessageController;

use App\Http\Middleware\DirectorOnly;

// ======================
// Public
// ======================
Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : view('welcome');
});

Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

// ======================
// After login redirect
// ======================
Route::get('/dashboard', function () {
    $user = Auth::user();
    if (!$user) return redirect('/');

    return match ($user->role) {
        'super_admin' => redirect()->route('super.dashboard'),
        'admin'       => redirect()->route('admin.dashboard'),
        'director'    => redirect()->route('director.dashboard'),
        'teacher'     => redirect()->route('teacher.dashboard'),
        'parent'      => redirect()->route('parent.dashboard'),
        'student'     => redirect()->route('student.dashboard'),
        default       => redirect('/'),
    };
})->middleware('auth')->name('dashboard');

// ======================
// Language
// ======================
Route::get('/lang/{locale}', function (string $locale) {
    if (!in_array($locale, ['en', 'fr', 'ar'], true)) abort(400);
    session(['locale' => $locale]);
    return back();
})->name('lang.switch');

// ======================
// Authenticated (common)
// ======================
Route::middleware('auth')->group(function () {
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

// =====================================================================
// ADMIN (School Admin)
// =====================================================================
Route::prefix('admin')
    ->middleware(['auth', 'admin'])
    ->as('admin.')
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
        Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');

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
        Route::get('/parents', [ParentFeesController::class, 'index'])->name('parents.index');
        Route::get('/parents/{parent}/fees', [ParentFeesController::class, 'edit'])->name('parents.fees.edit');
        Route::put('/parents/{parent}/fees', [ParentFeesController::class, 'update'])->name('parents.fees.update');

        // Users
        Route::resource('users', UserController::class)->except(['show']);
        Route::get('/users/suggest', [UserController::class, 'suggest'])->name('users.suggest');
        Route::get('/users/suggest-parents', [UserController::class, 'suggestParents'])->name('users.suggest_parents');

        // Subjects
        Route::resource('subjects', SubjectController::class)->except(['show']);

        // Courses / Homeworks
        Route::get('/courses', [AdminCourseController::class, 'index'])->name('courses.index');
        Route::get('/courses/create', [AdminCourseController::class, 'create'])->name('courses.create');
        Route::post('/courses', [AdminCourseController::class, 'store'])->name('courses.store');
        Route::get('/homeworks', [AdminHomeworkController::class, 'index'])->name('homeworks.index');
        Route::get('/homeworks/create', [AdminHomeworkController::class, 'create'])->name('homeworks.create');
        Route::post('/homeworks', [AdminHomeworkController::class, 'store'])->name('homeworks.store');
        Route::get('/homeworks/{homework}', [AdminHomeworkController::class, 'show'])->name('homeworks.show');
        Route::post('/homeworks/{homework}/approve', [AdminHomeworkController::class, 'approve'])->name('homeworks.approve');
        Route::post('/homeworks/{homework}/reject', [AdminHomeworkController::class, 'reject'])->name('homeworks.reject');
        Route::post('/courses/{course}/approve', [AdminCourseController::class, 'approve'])->name('courses.approve');
        Route::post('/courses/{course}/reject', [AdminCourseController::class, 'reject'])->name('courses.reject');
        Route::get('/timetable/settings', [AdminTimetableSettingsController::class, 'edit'])->name('timetable.settings.edit');
        Route::put('/timetable/settings', [AdminTimetableSettingsController::class, 'update'])->name('timetable.settings.update');
        Route::put('/timetable/{timetable}/move', [AdminTimetableController::class, 'updateTimePosition'])->name('timetable.move');
        Route::resource('timetable', AdminTimetableController::class)->except(['show']);
        Route::get('/notifications', [NotificationCenterController::class, 'index'])->name('notifications.index');
        Route::get('/notifications/{notification}/open', [NotificationCenterController::class, 'open'])->name('notifications.open');
        Route::post('/notifications/read-all', [NotificationCenterController::class, 'markAllRead'])->name('notifications.read_all');

        // News / Appointments / School Life
        Route::resource('news', AdminNewsController::class)->except(['show']);
        Route::resource('appointments', AdminAppointmentController::class)->except(['show']);
        Route::get('/appointments/{appointment}', [AdminAppointmentController::class, 'show'])->name('appointments.show');
        Route::post('/appointments/{appointment}/approve', [AdminAppointmentController::class, 'approve'])->name('appointments.approve');
        Route::post('/appointments/{appointment}/reject', [AdminAppointmentController::class, 'reject'])->name('appointments.reject');
        Route::resource('school-life', AdminSchoolLifeController::class)->except(['show']);

        // Teachers pedagogy
        Route::get('/teachers/pedagogy', [TeacherPedagogyController::class, 'index'])->name('teachers.pedagogy');
        Route::put('/teachers/{teacher}/pedagogy', [TeacherPedagogyController::class, 'update'])->name('teachers.pedagogy.update');
        Route::post('/teachers/{teacher}/pedagogy', [TeacherPedagogyController::class, 'update'])
            ->name('teachers.pedagogy.update_post'); // compat

        // ======================
        // Messages (Admin)
        // ======================
        Route::prefix('messages')->as('messages.')->group(function () {
            Route::get('/',        [AdminMessageController::class, 'index'])->name('index');
            Route::get('/pending', [AdminMessageController::class, 'pending'])->name('pending');

            Route::get('/create',  [AdminMessageController::class, 'create'])->name('create');
            Route::post('/',       [AdminMessageController::class, 'store'])->name('store');

            Route::get('/{message}', [AdminMessageController::class, 'show'])
                ->whereNumber('message')->name('show');

            Route::post('/{message}/approve', [AdminMessageController::class, 'approve'])
                ->whereNumber('message')->name('approve');

            Route::post('/{message}/reject', [AdminMessageController::class, 'reject'])
                ->whereNumber('message')->name('reject');
        });

        // ======================
        // Transport Management
        // ======================
        Route::prefix('transport')->as('transport.')->group(function () {
            // Use controller to provide required variables to the view
            Route::get('/', [TransportController::class, 'index'])->name('index');
            Route::resource('vehicles', VehicleController::class);
            Route::resource('routes', RouteController::class);
            Route::resource('assignments', TransportAssignmentController::class)->parameters(['assignments' => 'transportAssignment']);
        });
    });

// =====================================================================
// SUPER ADMIN
// =====================================================================
Route::prefix('super')
    ->middleware(['auth', 'super_admin'])
    ->as('super.')
    ->group(function () {

        Route::get('/dashboard', [SuperDashboardController::class, 'index'])->name('dashboard');

        Route::get('/schools/create', [SuperSchoolController::class, 'create'])->name('schools.create');
        Route::post('/schools', [SuperSchoolController::class, 'store'])->name('schools.store');

        Route::get('/schools/{school}/edit', [SuperSchoolController::class, 'edit'])->name('schools.edit');
        Route::put('/schools/{school}', [SuperSchoolController::class, 'update'])->name('schools.update');

        Route::delete('/schools/{school}', [SuperSchoolController::class, 'destroy'])->name('schools.destroy');
    });

// =====================================================================
// TEACHER
// =====================================================================
Route::prefix('teacher')
    ->middleware(['auth', 'teacher'])
    ->as('teacher.')
    ->group(function () {

        Route::get('/', [TeacherDashboardController::class, 'index'])->name('dashboard');

        // Courses
        Route::prefix('courses')->as('courses.')->group(function () {
            Route::get('/', [TeacherCourseController::class, 'index'])->name('index');
            Route::get('/create', [TeacherCourseController::class, 'create'])->name('create');
            Route::post('/', [TeacherCourseController::class, 'store'])->name('store');
        });

        // Homeworks
        Route::prefix('homeworks')->as('homeworks.')->group(function () {
            Route::get('/', [TeacherHomeworkController::class, 'index'])->name('index');
            Route::get('/create', [TeacherHomeworkController::class, 'create'])->name('create');
            Route::post('/', [TeacherHomeworkController::class, 'store'])->name('store');
        });

        // Assessments
        Route::prefix('assessments')->as('assessments.')->group(function () {
            Route::get('/', [TeacherAssessmentsController::class, 'index'])->name('index');
            Route::get('/create', [TeacherAssessmentsController::class, 'create'])->name('create');
            Route::post('/', [TeacherAssessmentsController::class, 'store'])->name('store');
        });

        // Grades
        Route::prefix('grades')->as('grades.')->group(function () {
            Route::get('/', [TeacherGradesController::class, 'index'])->name('index');
            Route::post('/', [TeacherGradesController::class, 'store'])->name('store');
        });

        // Attendance
        Route::prefix('attendance')->as('attendance.')->group(function () {
            Route::get('/', [TeacherAttendanceController::class, 'index'])->name('index');
            Route::post('/', [TeacherAttendanceController::class, 'store'])->name('store');
        });

        Route::get('/timetable', [TeacherTimetableController::class, 'index'])->name('timetable.index');
        Route::get('/notifications', [NotificationCenterController::class, 'index'])->name('notifications.index');
        Route::get('/notifications/{notification}/open', [NotificationCenterController::class, 'open'])->name('notifications.open');
        Route::post('/notifications/read-all', [NotificationCenterController::class, 'markAllRead'])->name('notifications.read_all');

        // ======================
        // Messages (Teacher)
        // ======================
        Route::prefix('messages')->as('messages.')->group(function () {
            Route::get('/',       [TeacherMessageController::class, 'index'])->name('index');
            Route::get('/create', [TeacherMessageController::class, 'create'])->name('create');
            Route::post('/',      [TeacherMessageController::class, 'store'])->name('store');

            Route::get('/{message}', [TeacherMessageController::class, 'show'])
                ->whereNumber('message')->name('show');
        });
    });

// =====================================================================
// PARENT
// =====================================================================
Route::prefix('parent')
    ->middleware(['auth', 'parent'])
    ->as('parent.')
    ->group(function () {

        Route::get('/', [ParentDashboardController::class, 'index'])->name('dashboard');

        Route::get('/courses', [ParentCoursesController::class, 'index'])->name('courses.index');
        Route::get('/homeworks', [ParentHomeworksController::class, 'index'])->name('homeworks.index');
        Route::get('/children', [ParentChildrenController::class, 'index'])->name('children.index');
        Route::get('/children/{student}/courses', [ParentCoursesController::class, 'childCourses'])->name('children.courses');
        Route::get('/children/{student}/homeworks', [ParentHomeworksController::class, 'childHomeworks'])->name('children.homeworks');
        Route::get('/children/{student}/timetable', [ParentTimetableController::class, 'childTimetable'])->name('children.timetable');

        Route::get('/courses/attachments/{attachment}', [ParentCoursesController::class, 'download'])->name('courses.attachments.download');
        Route::get('/homeworks/attachments/{attachment}', [ParentHomeworksController::class, 'download'])->name('homeworks.attachments.download');
        Route::get('/appointments/create', [ParentAppointmentController::class, 'create'])->name('appointments.create');
        Route::post('/appointments', [ParentAppointmentController::class, 'store'])->name('appointments.store');
        Route::get('/notifications', [ParentNotificationController::class, 'index'])->name('notifications.index');
        Route::get('/notifications/{notification}/open', [ParentNotificationController::class, 'open'])->name('notifications.open');
        Route::post('/notifications/{notification}/read', [ParentNotificationController::class, 'markAsRead'])->name('notifications.read');
        Route::post('/notifications/read-all', [NotificationCenterController::class, 'markAllRead'])->name('notifications.read_all');
        // ======================
        // Messages (Parent)
        // ======================
        Route::prefix('messages')->as('messages.')->group(function () {
            Route::get('/',       [ParentMessageController::class, 'index'])->name('index');
            Route::get('/create', [ParentMessageController::class, 'create'])->name('create');
            Route::post('/',      [ParentMessageController::class, 'store'])->name('store');

            Route::get('/{message}', [ParentMessageController::class, 'show'])
                ->whereNumber('message')->name('show');
        });
    });

// =====================================================================
// STUDENT
// =====================================================================
Route::prefix('student')
    ->middleware(['auth', 'student'])
    ->as('student.')
    ->group(function () {
        Route::get('/', [StudentDashboardController::class, 'index'])->name('dashboard');
        Route::get('/courses', [StudentCoursesController::class, 'index'])->name('courses.index');
        Route::get('/homeworks', [StudentHomeworksController::class, 'index'])->name('homeworks.index');
        Route::get('/timetable', [StudentTimetableController::class, 'index'])->name('timetable.index');
        Route::get('/notifications', [NotificationCenterController::class, 'index'])->name('notifications.index');
        Route::get('/notifications/{notification}/open', [NotificationCenterController::class, 'open'])->name('notifications.open');
        Route::post('/notifications/read-all', [NotificationCenterController::class, 'markAllRead'])->name('notifications.read_all');
    });

// =====================================================================
// DIRECTOR
// =====================================================================
Route::prefix('director')
    ->middleware(['auth', DirectorOnly::class])
    ->as('director.')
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

        // Results / Support / Fiche
        Route::get('/results', [DirectorResultsController::class, 'index'])->name('results.index');
        Route::get('/students/{student}/fiche', [DirectorStudentFicheController::class, 'show'])->name('students.fiche');
        Route::get('/support', [DirectorSupportController::class, 'index'])->name('support.index');

        // Councils
        Route::get('/councils', [DirectorCouncilController::class, 'index'])->name('councils.index');
        Route::get('/councils/create', [DirectorCouncilController::class, 'create'])->name('councils.create');
        Route::post('/councils', [DirectorCouncilController::class, 'store'])->name('councils.store');

        // Reports
        Route::get('/reports', [DirectorReportsController::class, 'index'])->name('reports.index');
        Route::get('/reports/create', [DirectorReportsController::class, 'create'])->name('reports.create');
        Route::post('/reports', [DirectorReportsController::class, 'store'])->name('reports.store');

        // Director messages
        Route::prefix('messages')->as('messages.')->group(function () {
            Route::get('/', [DirectorMessageController::class, 'index'])->name('index');
            Route::get('/{message}', [DirectorMessageController::class, 'show'])
                ->whereNumber('message')->name('show');
        });
    });
