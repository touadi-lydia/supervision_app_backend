<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'full name'=>$this->first_name . ' ' . $this->last_name,
            'email'=>$this->email,
            'phone number'=>$this->phone,
            'active'=>$this->is_active,
            'date of creation'=>$this->created_at->format('Y-m-d H:i'),
            'date of last modification'=>$this->updated_at->format('Y-m-d H:i'),
        ];
    }
}
