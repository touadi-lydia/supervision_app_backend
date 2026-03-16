public function researchers()
{
    return $this->belongsToMany(Researcher::class, 'research_researcher', 'research_supervision_id', 'researcher_id')
                ->withPivot('role')
                ->withTimestamps();
}