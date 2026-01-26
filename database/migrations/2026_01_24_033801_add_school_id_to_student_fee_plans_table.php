<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('student_fee_plans', function (Blueprint $table) {
            if (!Schema::hasColumn('student_fee_plans', 'school_id')) {
                $table->foreignId('school_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            }

            // drop old unique(student_id) and replace with unique per school
            $table->dropUnique('student_fee_plans_student_id_unique');
            $table->unique(['school_id', 'student_id'], 'sfp_school_student_unique');
        });
    }

    public function down(): void
    {
        Schema::table('student_fee_plans', function (Blueprint $table) {
            $table->dropUnique('sfp_school_student_unique');
            $table->unique('student_id', 'student_fee_plans_student_id_unique');
            $table->dropConstrainedForeignId('school_id');
        });
    }
};
