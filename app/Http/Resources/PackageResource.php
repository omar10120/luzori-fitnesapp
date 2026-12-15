<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PackageResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'duration' => $this->duration,
            'duration_unit' => $this->duration_unit,
            'price' => $this->price,
            'description' => $this->description,
            'status' => $this->status,
            'follow_up_price' => $this->follow_up_price,
            'food_recognition_limit' => $this->food_recognition_limit,
            'can_edit_workout' => (bool) $this->can_edit_workout,
            'includes_follow_up' => (bool) $this->includes_follow_up,
            'workout_programs_limit' => $this->workout_programs_limit,
            'diet_programs_limit' => $this->diet_programs_limit,
            'package_image' => getSingleMedia($this, 'package_image', null),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
