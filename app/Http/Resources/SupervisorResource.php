<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SupervisorResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'=>this->researcher_id,
            'full name'=>this->full_name,
            'email'=>this->email,
            'phone number'=>this->phone_number,
            'status'=>this->researcher_status,
            'date of creation'=>this->created_at->format('Y-m-d H:i'),
            'date of last modification'=>this->updated_at->format('Y-m-d H:i'),

        ];
    }
}