<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Researcher extends Model
{
    use HasFactory;

    protected $table = 'researchers';
    protected $primaryKey = 'researcher_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = true;

    protected $fillable = [
        'researcher_id',
        'user_id',
        'full_name',
        'email',
        'phone',
        'degree',
        'original_institution',
        'quality',
        'research_grade',
        'status',
        'hindex',
        'team',
        'url_dblp',
        'url_google_scholar',
        'url_researchgate',
        'url_personal',
        'role',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function supervisedProjects1()
    {
        return $this->hasMany(ProjectSupervision::class, 'supervisor1_id', 'researcher_id');
    }

    public function supervisedProjects2()
    {
        return $this->hasMany(ProjectSupervision::class, 'supervisor2_id', 'researcher_id');
    }
    public function supervisedResearch1()
    {
        return $this->hasMany(ResearchSupervision::class, 'supervisor1_id', 'researcher_id');
    }
    public function supervisedResearch2()
    {
        return $this->hasMany(ResearchSupervision::class, 'supervisor2_id', 'researcher_id');
    }

    public function previousResearches(){
    return $this->belongsToMany(
        PreviousResearch::class,  //99114
        'research_researcher',
        'researcher_id',
        'research_id'
    )->withPivot('role')->withTimestamps();
}
}