<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class WorkoutRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'user_id' => [
                'required',
                function ($attribute, $value, $fail) {
                    if ($value === 'global') {
                        return;
                    }
                    if (!\App\Models\User::whereKey($value)->exists()) {
                        $fail(__('validation.exists', ['attribute' => __('message.user')]));
                    }
                },
            ],
            'price' => 'nullable|required_if:user_id,global|numeric|min:0',
            'level_id' => 'nullable|exists:levels,id',
            'workout_type_id' => 'nullable|exists:workout_types,id',
            'status' => 'required|in:active,inactive',
            'workout_image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'days' => 'required|array|min:1',
            'days.*.name' => 'required|string|max:255',
            'days.*.weekday' => 'nullable|string|max:50',
            'days.*.is_rest' => 'nullable|in:0,1',
            'days.*.exercises' => 'nullable|array',
            'days.*.exercises.*.video_gallery_id' => 'nullable|exists:video_galleries,id',
            'days.*.exercises.*.exercise_id' => 'nullable|exists:exercises,id',
            'days.*.exercises.*.duration' => 'nullable|string|max:20',
            'days.*.exercises.*.sets' => 'nullable|array',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $data = [
            'status' => true,
            'message' => $validator->errors()->first(),
            'all_message' => $validator->errors(),
        ];

        if (request()->is('api*') || $this->ajax()) {
            throw new HttpResponseException(response()->json($data, 422));
        }

        throw new HttpResponseException(redirect()->back()->withInput()->with('errors', $validator->errors()));
    }
}
