<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SingleProjectSupervisionResource extends JsonResource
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

                'supervisor1_id' => $this->supervisor1_id,
                'supervisor2_id' => $this->supervisor2_id,
                'supervisor1_name' => $this->supervisor1?->full_name,
                'supervisor2_name' => $this->supervisor2?->full_name,
                'supervisor1_email' => $this->supervisor1?->email,
                'supervisor2_email' => $this->supervisor2?->email,

                'student1_id' => $this->intern1_id,
                'student2_id' => $this->intern2_id,
                'student1_full_name' => $this->student1?->first_name . ' ' . $this->student1?->last_name,
                'student2_full_name' => $this->student2?->first_name . ' ' . $this->student2?->last_name ,
                'student1_email' => $this->student1?->email,
                'student2_email' => $this->student2?->email,
            'theme'=>$this->theme,
            'title'=>$this->title,
            'type'=>$this->type,
            'key_words'=>$this->key_words,
            'summary'=>$this->summary,
            'status'=>$this->status,
            'start_date'=>$this->start_date?->format('Y-m-d'),
            'real_end_date'=>$this->real_end_date?->format('Y-m-d'),
            'prevented_date'=>$this->planned_end_date?->format('Y-m-d'),
            'added'=>$this->created_at?->format('Y-m-d'),
            'last_modified'=>$this->updated_at ?->format('Y-m-d'),

        ];
    }
}
