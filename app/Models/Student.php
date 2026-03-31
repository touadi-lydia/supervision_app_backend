<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $table = 'students';
    protected $primaryKey = 'student_id';
    public $incrementing = false;
    public $timestamps = true;

    protected $fillable = [
        'student_id',
        'first_name',
        'last_name',
        'institution',
        'level',
        'speciality',
        'academic_year',
        'status'
    ];

    public function student1()
    {
        return $this->hasMany(ProjectSupervision::class, 'student1_id', 'student_id');
    }
    public function student2()
    {
        return $this->hasMany(ProjectSupervision::class, 'student2_id', 'student_id');
    }
}