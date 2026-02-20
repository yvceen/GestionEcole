<?php

namespace Database\Seeders;

use App\Models\Classroom;
use App\Models\Level;
use App\Models\School;
use App\Models\Timetable;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TimetableSeeder extends Seeder
{
    public function run(): void
    {
        $school = School::first();
        if (!$school) {
            $school = School::create([
                'name' => 'Ecole Demo',
                'slug' => 'ecole-demo-' . Str::lower(Str::random(6)),
                'is_active' => true,
            ]);
        }

        $level = Level::firstOrCreate(
            ['code' => 'ETD1'],
            ['name' => 'Niveau ETD 1', 'sort_order' => 1, 'is_active' => true]
        );
        $level->school_id = $school->id;
        $level->save();

        $classroom = Classroom::firstOrCreate(
            ['level_id' => $level->id, 'section' => 'A'],
            ['name' => 'ETD 1A', 'sort_order' => 1, 'is_active' => true]
        );
        $classroom->school_id = $school->id;
        $classroom->save();

        $teacher = User::firstOrCreate(
            ['email' => 'enseignant@school.test'],
            [
                'school_id' => $school->id,
                'name' => 'Enseignant Demo',
                'password' => Hash::make('password'),
                'role' => User::ROLE_TEACHER,
                'is_active' => true,
            ]
        );

        $slots = [
            ['day' => 1, 'start_time' => '08:00', 'end_time' => '09:00', 'subject' => 'Mathematiques', 'room' => 'A1'],
            ['day' => 1, 'start_time' => '09:15', 'end_time' => '10:15', 'subject' => 'Francais', 'room' => 'A1'],
            ['day' => 2, 'start_time' => '08:00', 'end_time' => '09:00', 'subject' => 'Sciences', 'room' => 'Labo 2'],
            ['day' => 3, 'start_time' => '10:30', 'end_time' => '11:30', 'subject' => 'Histoire', 'room' => 'A2'],
            ['day' => 4, 'start_time' => '11:45', 'end_time' => '12:45', 'subject' => 'Anglais', 'room' => 'A3'],
            ['day' => 5, 'start_time' => '08:00', 'end_time' => '09:00', 'subject' => 'Informatique', 'room' => 'Info 1'],
        ];

        foreach ($slots as $slot) {
            Timetable::updateOrCreate(
                [
                    'school_id' => $school->id,
                    'classroom_id' => $classroom->id,
                    'day' => $slot['day'],
                    'start_time' => $slot['start_time'],
                ],
                [
                    'end_time' => $slot['end_time'],
                    'subject' => $slot['subject'],
                    'teacher_id' => $teacher->id,
                    'room' => $slot['room'],
                ]
            );
        }
    }
}

