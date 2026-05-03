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
    'full_name',
    'email',
    'phone',
    'degree',              // was 'diploma'
    'original_institution',
    'role',                // was 'quality'
    'research_grade',
    'status',              // was 'researcher_status'
    'hindex',
    'team',
    'url_dblp',            // was 'dblp_url'
    'url_google_scholar',  // was 'google_scholar_url'
    'url_researchgate',    // was 'researchgate_url'
    'url_personal',        // was 'personal_website_url'
];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function projectSupervisions()
{
    return $this->hasMany(\App\Models\ProjectSupervision::class, 'supervisor1_id', 'researcher_id');
}

public function researchSupervisions()
{
    return $this->hasMany(\App\Models\ResearchSupervision::class, 'supervisor1_id', 'researcher_id');
}
}