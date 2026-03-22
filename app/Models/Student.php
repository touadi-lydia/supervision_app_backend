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
}