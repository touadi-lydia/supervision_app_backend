<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResearchSupervision extends Model
{
    use HasFactory;

    protected $table = 'research_supervisions';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'researcher1_id',
        'supervisor1_id',
        'supervisor2_id',
        'type',
        'title',
        'theme',
        'summary',
        'key_words',
        'start_date',
        'planned_end_date',
        'prevented_date',
        'real_end_date',
        'status'
    ];

    public function researchers()
    {
        return $this->belongsToMany(Researcher::class, 'research_researcher', 'research_supervision_id', 'researcher_id')
                    ->withPivot('role')
                    ->withTimestamps();
    }
    public function supervisor1()
    {
        return $this->belongsTo(Researcher::class, 'supervisor1_id', 'researcher_id');
    }

    // Supervisor 2 (nullable)
    public function supervisor2()
    {
        return $this->belongsTo(Researcher::class, 'supervisor2_id', 'researcher_id');
    }
    public function researcher1()
    {
        return $this->belongsTo(Researcher::class, 'researcher1_id', 'researcher_id');
    }
    protected $casts = [
    'start_date'     => 'date',
    'prevented_date' => 'date',
    'planned_end_date' => 'date',
    'real_end_date'  => 'date',
    ];
}