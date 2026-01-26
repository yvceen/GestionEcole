<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\StudentFeePlan;
use Illuminate\Http\Request;

class StudentFeePlanController extends Controller
{
    public function edit(Student $student)
    {
        $student->load(['feePlan', 'parentUser', 'classroom.level']);

        // إذا ماكانش feePlan (احتياط)
        if (!$student->feePlan) {
            $student->feePlan = StudentFeePlan::create([
                'student_id' => $student->id,
                'starts_month' => 9,
            ]);
            $student->load('feePlan');
        }

        return view('admin.students.fees.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $student->load('feePlan');

        $data = $request->validate([
            'tuition_monthly' => ['required','numeric','min:0'],
            'transport_monthly' => ['nullable','numeric','min:0'],
            'canteen_monthly' => ['nullable','numeric','min:0'],
            'insurance_yearly' => ['nullable','numeric','min:0'],
            'starts_month' => ['required','integer','min:1','max:12'],
            'notes' => ['nullable','string','max:2000'],
        ]);

        $student->feePlan->update([
            'tuition_monthly' => $data['tuition_monthly'],
            'transport_monthly' => $data['transport_monthly'] ?? 0,
            'canteen_monthly' => $data['canteen_monthly'] ?? 0,
            'insurance_yearly' => $data['insurance_yearly'] ?? 0,
            'starts_month' => $data['starts_month'],
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Fees updated');
    }
}
