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
            'role'=>$this->role, 
            'full_name'=>$this->last_name .' '.$this->first_name, 
            'last_name'=>$this->last_name , 
            'first_name'=>$this->first_name , 
            'email'=>$this->email, 
            'phone'=>$this->phone,
            'active'=>$this->is_active, 
            'degree' => $this->researcher?->degree,
            'original_institution' => $this->researcher?->original_institution, 
            'researcher_status' => $this->researcher?->role, 
            'researcher_grade' => $this->researcher?->research_grade, 
            'hindex' => $this->researcher?->hindex, 
            'team' => $this->researcher?->team, 
            'url_dblp' => $this->researcher?->url_dblp, 
            'url_google_scholar' => $this->researcher?->url_google_scholar,  
            'url_researchgate' => $this->researcher?->url_researchgate,  
            'url_personal' => $this->researcher?->url_personal,  
            // include researches
            'previous_researches' => $this->researcher?->previousResearches->map(fn($research) => [
                'id'          => $research->id,
                'title'       => $research->titre,
                'theme'       => $research->theme,
                'start_date'  => $research->start_date,
                'end_date'    => $research->end_date,
                'role'        => $research->pivot->role, // team leader or member
            ]),
            // add other researcher fields like his researches 
            'date_creation'=>$this->created_at->format('Y-m-d'),
            'date_last_modification'=>$this->updated_at->format('Y-m-d'),
        ];  
    }
}

