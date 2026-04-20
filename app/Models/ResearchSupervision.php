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
        'date',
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
}