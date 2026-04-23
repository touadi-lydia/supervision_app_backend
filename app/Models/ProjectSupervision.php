<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectSupervision extends Model
{
    use HasFactory;

    protected $table = 'project_supervisions';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'student1_id',
        'student2_id',
        'intern1_id',
        'intern2_id',
        'supervisor1_id',
        'supervisor2_id',
        'type',
        'title',
        'theme',
        'summary',
        'key_words',
        'start_date', 
        'prevented_date',
        'planned_end_date',
        'real_end_date',
        'status'
    ];

    public function supervisor1()
    {
        return $this->belongsTo(Researcher::class, 'supervisor1_id', 'researcher_id');
    }

    // Supervisor 2 (nullable)
    public function supervisor2()
    {
        return $this->belongsTo(Researcher::class, 'supervisor2_id', 'researcher_id');
    }
     
    // Student 1
    public function student1()
    {
        return $this->belongsTo(Student::class, 'intern1_id', 'id');
    }

    // Student 2 (nullable)
    public function student2()
    {
        return $this->belongsTo(Student::class, 'intern2_id', 'id');
    }
    
    protected $casts = [
    'start_date'     => 'date',
    'prevented_date' => 'date',
    'planned_end_date' => 'date',
    'real_end_date'  => 'date',
    ];
    // i guess here we should change the fillable i changed it now to rerun the migrations wait check d'abprds your tables then choufi if we need to rerun them
}