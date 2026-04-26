<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResearchResearcher extends Model
{
    use HasFactory;

    // Force Laravel to use the correct table name
    protected $table = 'research_researcher';

    protected $fillable = [
        'researcher_id',
        'research_id',
        'role',
    ];
    
    public function researcher()
    {
        return $this->belongsTo(Researcher::class, 'researcher_id', 'researcher_id');
    }
    public function research()
    {
        return $this->belongsTo(PreviousResearch::class, 'research_id', 'id');
    }

}