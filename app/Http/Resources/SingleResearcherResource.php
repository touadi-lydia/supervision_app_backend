<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SingleResearcherResource extends JsonResource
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
            'full name'=>$this->full_name,
            'email'=>$this->email,
            'phone number'=>$this->phone,
            'diploma' => $this->researcher?->diploma,
            'quality' => $this->researcher?->quality, 
            'original_institution' => $this->researcher?->original_institution, 
            'researcher_status' => $this->researcher?->researcher_status, 
            'hindex' => $this->researcher?->hindex, 
            'team' => $this->researcher?->team, 
            'dblp_url' => $this->researcher?->dblp_url, 
            'google_scholar_url' => $this->researcher?->google_scholar_url, 
            'researchgate_url' => $this->researcher?->researchgate_url, 
            'personal_website_url' => $this->researcher?->personal_website_url, 
            'active'=>$this->is_active,
            // add other researcher fields 
            'date of creation'=>$this->created_at->format('Y-m-d H:i'),
            'date of last modification'=>$this->updated_at->format('Y-m-d H:i'),
        ];  
    }
}
