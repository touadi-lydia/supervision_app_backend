<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SingleResearchSupervisionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'=>$this->id,
            'supervisor1_id' => $this->supervisor1?->researcher_id,
            'supervisor2_id' => $this->supervisor2?->researcher_id,
            'supervisor1_name' => $this->supervisor1?->full_name,
            'supervisor2_name' => $this->supervisor2?->full_name,
            'supervisor1_email' => $this->supervisor1?->email,
            'supervisor2_email' => $this->supervisor2?->email,
            'researcher1_id' => $this->researcher1?->researcher_id,
            'researcher1_name' => $this->researcher1?->full_name,
            'researcher1_email' => $this->researcher1?->email,
            'theme'=>$this->theme,
            'title'=>$this->title,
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
