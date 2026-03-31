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
        'supervisor1_id',
        'supervisor2_id',
        'type',
        'title',
        'theme',
        'summary',
        'key_words',
        'start_date', 
        'prevented_date',
        'real_end_date',
        'status'
    ];
}