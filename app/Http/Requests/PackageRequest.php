<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class PackageRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'duration_unit' => 'required|in:monthly,yearly',
            'duration' => 'required|integer|min:1|max:12',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'follow_up_price' => 'nullable|numeric|min:0',
            'food_recognition_limit' => 'nullable|integer|min:0',
            'can_edit_workout' => 'nullable|boolean',
            'includes_follow_up' => 'nullable|boolean',
            'workout_programs_limit' => 'nullable|integer|min:0',
            'diet_programs_limit' => 'nullable|integer|min:0',
            'users' => 'nullable|array',
            'users.*' => 'exists:users,id',
            'package_image' => 'nullable|image',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $data = [
            'status' => true,
            'message' => $validator->errors()->first(),
            'all_message' => $validator->errors(),
        ];

        if (request()->is('api*')) {
            throw new HttpResponseException(response()->json($data, 422));
        }

        if ($this->ajax()) {
            throw new HttpResponseException(response()->json($data, 422));
        }

        throw new HttpResponseException(redirect()->back()->withInput()->with('errors', $validator->errors()));
    }
}
