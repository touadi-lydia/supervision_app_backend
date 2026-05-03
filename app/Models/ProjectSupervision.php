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
        'planned_end_date',
        'real_end_date',
        'status',
    ];

    // ── Relationships ──────────────────────────────
    public function supervisor1()
    {
        return $this->belongsTo(Researcher::class, 'supervisor1_id', 'researcher_id');
    }

    public function supervisor2()
    {
        return $this->belongsTo(Researcher::class, 'supervisor2_id', 'researcher_id');
    }

    public function intern1()
    {
        return $this->belongsTo(Student::class, 'intern1_id', 'id');
    }

    public function intern2()
    {
        return $this->belongsTo(Student::class, 'intern2_id', 'id');
    }
}