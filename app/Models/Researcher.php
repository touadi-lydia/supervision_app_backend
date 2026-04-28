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
        'diploma',
        'original_institution',
        'quality',
        'research_grade',
        'researcher_status',
        'hindex',
        'team',
        'dblp_url',
        'google_scholar_url',
        'researchgate_url',
        'personal_website_url',
        'user_id'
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