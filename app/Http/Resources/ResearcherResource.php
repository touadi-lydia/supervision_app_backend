<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ResearcherResource extends JsonResource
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
            'researcher_id' => $this->researcher?->researcher_id,
            'role'=>$this->role, 
            'full_name'=>$this->last_name.' '.$this->first_name,
            'email'=>$this->email,
            'phone'=>$this->phone,
            'active'=>$this->is_active,
            'date_creation'=>$this->created_at->format('Y-m-d'),
        ];
    }
}
