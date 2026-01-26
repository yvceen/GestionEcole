<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToSchool;

class Classroom extends Model
{
    use BelongsToSchool;
    protected $fillable = ['level_id','section','name','sort_order','is_active'];

    public function level()
    {
        return $this->belongsTo(Level::class);
    }

    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function fee()
    {
        return $this->hasOne(\App\Models\ClassroomFee::class);
    }
   
    
}
