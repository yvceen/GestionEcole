<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use App\Models\Classroom;
use Illuminate\Http\Request;
use App\Models\ParentStudentFee;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $classroomId = $request->get('classroom');
        $q = trim((string)$request->get('q'));

        $classrooms = Classroom::with('level')
            ->where('is_active', true)
            ->orderBy('level_id')
            ->orderBy('sort_order')
            ->get();

        $studentsQuery = Student::with([
                'parentUser:id,name,phone',
                'classroom.level',
            ])
            ->when($classroomId, fn($qq) => $qq->where('classroom_id', $classroomId))
            ->when($q !== '', function ($qq) use ($q) {
                $qq->where(function ($sub) use ($q) {
                    $sub->where('full_name', 'like', "%{$q}%")
                        ->orWhereHas('parentUser', function ($p) use ($q) {
                            $p->where('name', 'like', "%{$q}%")
                              ->orWhere('phone', 'like', "%{$q}%")
                              ->orWhere('email', 'like', "%{$q}%");
                        });
                });
            })
            ->orderByDesc('id');

        $students = $studentsQuery->paginate(20)->withQueryString();

        return view('admin.students.index', compact('students', 'classrooms', 'classroomId', 'q'));
    }

    public function suggest(Request $request)
    {
        $q = trim((string)$request->get('q'));
        if (mb_strlen($q) < 2) return response()->json([]);

        $items = Student::with(['parentUser:id,name,phone', 'classroom:id,name'])
            ->where(function ($qq) use ($q) {
                $qq->where('full_name', 'like', "%{$q}%")
                   ->orWhereHas('parentUser', function ($p) use ($q) {
                       $p->where('name', 'like', "%{$q}%")
                         ->orWhere('phone', 'like', "%{$q}%")
                         ->orWhere('email', 'like', "%{$q}%");
                   });
            })
            ->orderBy('full_name')
            ->limit(8)
            ->get()
            ->map(fn($s) => [
                'id' => $s->id,
                'label' => $s->full_name,
                'meta' => ($s->classroom?->name ?? '-') .
                    ' • Parent: ' . ($s->parentUser?->name ?? '-') .
                    ' • ' . ($s->parentUser?->phone ?? '—'),
            ]);

        return response()->json($items);
    }

    public function create()
    {
        $classrooms = Classroom::with('level')
            ->where('is_active', true)
            ->orderBy('level_id')
            ->orderBy('sort_order')
            ->get();

        $parents = User::where('role', 'parent')->orderBy('name')->get();

        return view('admin.students.create', compact('classrooms', 'parents'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name'       => ['required','string','max:255'],
            'birth_date'      => ['nullable','date'],
            'gender'          => ['nullable','in:male,female'],
            'parent_user_id'  => ['nullable','exists:users,id'],
            'classroom_id'    => ['required','exists:classrooms,id'],

            'tuition_monthly'   => ['required','numeric','min:0'],
            'canteen_monthly'   => ['nullable','numeric','min:0'],
            'transport_monthly' => ['nullable','numeric','min:0'],
            'insurance_yearly'  => ['nullable','numeric','min:0'],
            'insurance_paid'    => ['nullable','boolean'],
        ]);

        $student = Student::create([
            'full_name'      => $data['full_name'],
            'birth_date'     => $data['birth_date'] ?? null,
            'gender'         => $data['gender'] ?? null,
            'parent_user_id' => $data['parent_user_id'] ?? null,
            'classroom_id'   => $data['classroom_id'],
        ]);

        \App\Models\StudentFeePlan::updateOrCreate(
            ['student_id' => $student->id],
            [
                'tuition_monthly'   => $data['tuition_monthly'],
                'canteen_monthly'   => $data['canteen_monthly'] ?? 0,
                'transport_monthly' => $data['transport_monthly'] ?? 0,
                'insurance_yearly'  => $data['insurance_yearly'] ?? 0,
                'insurance_paid'    => (bool)($data['insurance_paid'] ?? false),
                'starts_month'      => 9,
            ]
        );

        return redirect()->route('admin.students.index')->with('success', 'Élève ajouté.');
    }

    public function edit(Student $student)
    {
        $student->load(['parentUser','classroom.level','feePlan']);

        $classrooms = Classroom::with('level')
            ->where('is_active', true)
            ->orderBy('level_id')
            ->orderBy('sort_order')
            ->get();

        $parents = User::where('role', 'parent')->orderBy('name')->get();

        $fee = ParentStudentFee::where('parent_user_id', $student->parent_user_id)
            ->where('student_id', $student->id)
            ->first();

        return view('admin.students.edit', compact('student','classrooms','parents','fee'));
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'full_name' => ['required','string','max:255'],
            'birth_date' => ['nullable','date'],
            'gender' => ['nullable','in:male,female'],
            'parent_user_id' => ['nullable','exists:users,id'],
            'classroom_id' => ['required','exists:classrooms,id'],

            'tuition_monthly'   => ['required','numeric','min:0'],
            'canteen_monthly'   => ['nullable','numeric','min:0'],
            'transport_monthly' => ['nullable','numeric','min:0'],
            'insurance_yearly'  => ['nullable','numeric','min:0'],
            'insurance_paid'    => ['nullable','boolean'],
        ]);

        $student->update([
            'full_name' => $data['full_name'],
            'birth_date' => $data['birth_date'] ?? null,
            'gender' => $data['gender'] ?? null,
            'parent_user_id' => $data['parent_user_id'] ?? null,
            'classroom_id' => $data['classroom_id'],
        ]);

        $student->feePlan()->updateOrCreate(
            ['student_id' => $student->id],
            [
                'tuition_monthly'   => $data['tuition_monthly'],
                'canteen_monthly'   => $data['canteen_monthly'] ?? 0,
                'transport_monthly' => $data['transport_monthly'] ?? 0,
                'insurance_yearly'  => $data['insurance_yearly'] ?? 0,
                'insurance_paid'    => (bool)($data['insurance_paid'] ?? false),
                'starts_month'      => 9,
            ]
        );

        return redirect()->route('admin.students.index')->with('success', 'Élève modifié.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('admin.students.index')->with('success', 'Élève supprimé.');
    }
}
