<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ResearchSupervisionResource extends JsonResource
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
            'title'=>$this->title,
            'supervisor1' => $this->supervisor1->user?->last_name .' '.$this->supervisor1->user?->first_name,
            'supervisor2' => $this->supervisor2?->user?->last_name .' '.$this->supervisor2?->user?->first_name,
            'researcher' => $this->researcher1?->user?->last_name .' '.$this->researcher1?->user?->first_name,
            'status'=>$this->status,
            'start_date'=>$this->start_date?->format('Y-m-d'),
            'prevented_date'=>$this->planned_end_date?->format('Y-m-d'),
            'real_end_date'=>$this->real_end_date?->format('Y-m-d'),
        ];
    }
}
