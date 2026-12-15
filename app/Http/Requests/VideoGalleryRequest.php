<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class VideoGalleryRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $method = strtolower($this->method());
        $rules = [
            'name' => 'nullable|string|max:255',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'equipment_ids' => 'nullable|array',
            'equipment_ids.*' => 'integer|exists:equipment,id',
            'bodypart_ids' => 'nullable|array',
            'bodypart_ids.*' => 'integer|exists:body_parts,id',
            'workout_type_ids' => 'nullable|array',
            'workout_type_ids.*' => 'integer|exists:workout_types,id',
            'injury_ids' => 'nullable|array',
            'injury_ids.*' => 'integer|exists:injures,id',
            'joint_ids' => 'nullable|array',
            'joint_ids.*' => 'integer|exists:exercise_joints,id',
        ];

        if ($method === 'post') {
            $rules['gallery_video'] = 'required|file|mimetypes:video/mp4,video/webm,video/quicktime,video/x-msvideo,video/x-matroska|max:102400';
        } else {
            $rules['gallery_video'] = 'nullable|file|mimetypes:video/mp4,video/webm,video/quicktime,video/x-msvideo,video/x-matroska|max:102400';
        }

        return $rules;
    }

    protected function failedValidation(Validator $validator)
    {
        $data = [
            'status' => true,
            'message' => $validator->errors()->first(),
            'all_message' => $validator->errors(),
        ];

        if ($this->ajax() || request()->is('api*')) {
            throw new HttpResponseException(response()->json($data, 422));
        }

        throw new HttpResponseException(redirect()->back()->withInput()->with('errors', $validator->errors()));
    }
}
