<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassGroup extends Model
{
    protected $fillable = [
        'class_id',
        'academic_year_id',
        'name',
        'wali_guru_id'
    ];

    public function schoolClass()
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function waliGuru()
    {
        return $this->belongsTo(User::class, 'wali_guru_id');
    }

    public function students()
    {
        return $this->hasMany(Student::class);
    }
}
