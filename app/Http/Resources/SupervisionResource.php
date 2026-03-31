<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SupervisionResource extends JsonResource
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
            'supervisors' => [
                'supervisor1' => $this->supervisor1_id,
                'supervisor2' => $this->supervisor2_id,
            ],
            'students' => [
                'student1' => $this->student1?->first_name . ' ' . $this->student1?->last_name,
                'student2' => $this->student2?->first_name . ' ' . $this->student2?->last_name ,
            ],
            'date of creation'=>$this->created_at->format('Y-m-d H:i'),
            'date of last modification'=>$this->updated_at->format('Y-m-d H:i'),
        ];
    }
}
