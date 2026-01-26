<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToSchool;

class StudentFeePlan extends Model
{
    use BelongsToSchool;
    protected $fillable = [
        'student_id',
        'tuition_monthly',
        'transport_monthly',
        'canteen_monthly',
        'insurance_yearly',
        'starts_month',
        'notes',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
