<?php

namespace Tests\Feature\Parent;

use App\Models\Classroom;
use App\Models\Level;
use App\Models\School;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ParentPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_parent_can_access_children_portal_pages(): void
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

        $parent = User::factory()->create([
            'school_id' => $school->id,
            'role' => 'parent',
            'is_active' => true,
        ]);

        $student = Student::create([
            'school_id' => $school->id,
            'full_name' => 'Child One',
            'parent_user_id' => $parent->id,
            'classroom_id' => $classroom->id,
        ]);

        $this->actingAs($parent);

        $this->get('/parent/children')->assertOk();
        $this->get('/parent/children/' . $student->id . '/courses')->assertOk();
        $this->get('/parent/children/' . $student->id . '/homeworks')->assertOk();
    }

    public function test_parent_cannot_access_other_parents_child_pages(): void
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

        $ownerParent = User::factory()->create([
            'school_id' => $school->id,
            'role' => 'parent',
            'is_active' => true,
        ]);
        $otherParent = User::factory()->create([
            'school_id' => $school->id,
            'role' => 'parent',
            'is_active' => true,
        ]);

        $student = Student::create([
            'school_id' => $school->id,
            'full_name' => 'Child Protected',
            'parent_user_id' => $ownerParent->id,
            'classroom_id' => $classroom->id,
        ]);

        $this->actingAs($otherParent);

        $coursesResponse = $this->get('/parent/children/' . $student->id . '/courses');
        $homeworksResponse = $this->get('/parent/children/' . $student->id . '/homeworks');

        $this->assertTrue(in_array($coursesResponse->getStatusCode(), [403, 404], true));
        $this->assertTrue(in_array($homeworksResponse->getStatusCode(), [403, 404], true));
    }
}

