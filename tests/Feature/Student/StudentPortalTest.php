<?php

namespace Tests\Feature\Student;

use App\Models\Classroom;
use App\Models\Level;
use App\Models\School;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class StudentPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_dashboard_and_pages_are_accessible(): void
    {
        $school = School::create([
            'name' => 'Test School',
            'slug' => 'test-school-' . Str::lower(Str::random(6)),
            'is_active' => true,
        ]);

        $level = Level::create([
            'code' => 'LVL' . Str::upper(Str::random(5)),
            'name' => 'Level 1',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        $level->school_id = $school->id;
        $level->save();

        $classroom = Classroom::create([
            'level_id' => $level->id,
            'section' => 'A',
            'name' => 'Class A',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        $classroom->school_id = $school->id;
        $classroom->save();

        $studentUser = User::factory()->create([
            'school_id' => $school->id,
            'role' => 'student',
            'is_active' => true,
        ]);

        Student::create([
            'school_id' => $school->id,
            'full_name' => 'Student Smoke',
            'parent_user_id' => null,
            'user_id' => $studentUser->id,
            'classroom_id' => $classroom->id,
        ]);

        $this->actingAs($studentUser);

        $this->get('/student')->assertOk();
        $this->get('/student/courses')->assertOk();
        $this->get('/student/homeworks')->assertOk();
    }
}

