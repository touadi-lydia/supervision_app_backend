<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $table = 'students';

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'first_name',
        'last_name',
        'email',
        'institution',
        'level',
        'speciality',
        'academic_year',
        'status'
    ];

    public function supervisions()
{
    return $this->hasMany(\App\Models\ProjectSupervision::class, 'intern1_id', 'id');
}
    
}