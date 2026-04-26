<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PreviousResearch extends Model
{
    use HasFactory;

    protected $table = 'previous_researches';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'start_date',
        'end_date',
        'title',
        'theme',
        'resume'
    ];
    
}