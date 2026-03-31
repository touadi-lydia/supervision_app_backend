<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'student_id'=>$this->student_id,
            'first_name'=>$this->first_name ,
            'last_name'=>$this->last_name ,
            //'email'=>$this->email ,
            'institution' =>$this->institution, 
            'level' => $this->level, 
            'speciality'=>$this->speciality,
            'status'=>$this->status,
            'academic_year'=>$this->academic_year,
        ];
    }
}