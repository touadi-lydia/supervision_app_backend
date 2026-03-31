<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SingleSupervisionResource extends JsonResource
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
            'supervisors' => [
                'supervisor1_id' => $this->supervisor1?->full_name,
                'supervisor2_id' => $this->supervisor2?->full_name,
                'supervisor1_name' => $this->supervisor1_id,
                'supervisor2_name' => $this->supervisor1_id,
                'supervisor1_email' => $this->supervisor1?->email,
                'supervisor2_email' => $this->supervisor2?->email,
            ],
            'students' => [
                'student1_name' => $this->student1?->first_name . ' ' . $this->student1?->last_name,
                'student2_name' => $this->student2?->first_name . ' ' . $this->student2?->last_name ,
                'student1_id' => $this->student1_id,
                'student2_id' => $this->student2_id,
            ],
            'theme'=>$this->theme,
            'title'=>$this->title,
            'type'=>$this->type,
            'keywords'=>$this->keywords,
            'summary'=>$this->summary,
            'status'=>$this->status,
            'start_date'=>$this->start_date?->format('Y-m-d'),
            'real_end_date'=>$this->real_end_date?->format('Y-m-d'),
            'prevented_date'=>$this->prevented_date?->format('Y-m-d'),
        ];
    }
}
