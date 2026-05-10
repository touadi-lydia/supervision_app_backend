<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectSupervisionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
         return [
            'id'=>$this->id,
            'theme'=>$this->theme,
            'type'=>$this->type,
                'supervisor1' => $this->supervisor1->user?->last_name .' '.$this->supervisor1->user?->first_name,
                'supervisor2' => $this->supervisor2?->user?->last_name .' '.$this->supervisor2?->user?->first_name,
                'student1' => $this->student1?->first_name . ' ' . $this->student1?->last_name,
                'student2' => $this->student2?->first_name . ' ' . $this->student2?->last_name ,
            'status'=>$this->status,
            'start_date'=>$this->start_date?->format('Y-m-d'),
            'prevented_date'=>$this->planned_end_date?->format('Y-m-d'),
            'real_end_date'=>$this->real_end_date?->format('Y-m-d'),

        ];
    }
}
