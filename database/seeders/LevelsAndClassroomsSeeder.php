<?php

namespace Database\Seeders;

use App\Models\Classroom;
use App\Models\Level;
use Illuminate\Database\Seeder;

class LevelsAndClassroomsSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Preschool / Primary
            ['code' => 'MS',  'name' => 'MS',  'sections' => []],
            ['code' => 'GS',  'name' => 'GS',  'sections' => []],

            // CP with sections A-D
            ['code' => 'CP',  'name' => 'CP',  'sections' => ['A','B','C','D']],

            // CE1, CE2 with sections A-D (زيد ولا نقص كيف بغيتي)
            ['code' => 'CE1', 'name' => 'CE1', 'sections' => ['A','B','C','D']],
            ['code' => 'CE2', 'name' => 'CE2', 'sections' => ['A','B','C','D']],

            // CM1, CM2 (إلا عندكم sections زيدهم)
            ['code' => 'CM1', 'name' => 'CM1', 'sections' => []],
            ['code' => 'CM2', 'name' => 'CM2', 'sections' => []],

            // College (كتكتبوه CE6 ولا 6e — نخليو code = 6E)
            ['code' => '6E',  'name' => '6e',  'sections' => []],

            // 1AC 2AC 3AC
            ['code' => '1AC', 'name' => '1AC', 'sections' => []],
            ['code' => '2AC', 'name' => '2AC', 'sections' => []],
            ['code' => '3AC', 'name' => '3AC', 'sections' => []],
        ];

        $order = 1;

        foreach ($data as $lvl) {
            $level = Level::updateOrCreate(
                ['code' => $lvl['code']],
                ['name' => $lvl['name'], 'sort_order' => $order++, 'is_active' => true]
            );

            // If no sections: create one classroom with section = null (e.g. "MS", "1AC")
            if (empty($lvl['sections'])) {
                Classroom::updateOrCreate(
                    ['level_id' => $level->id, 'section' => null],
                    ['name' => $level->name, 'sort_order' => 1, 'is_active' => true]
                );
                continue;
            }

            // With sections: CP A, CP B...
            $i = 1;
            foreach ($lvl['sections'] as $sec) {
                Classroom::updateOrCreate(
                    ['level_id' => $level->id, 'section' => $sec],
                    ['name' => $level->name.' '.$sec, 'sort_order' => $i++, 'is_active' => true]
                );
            }
        }
    }
}
