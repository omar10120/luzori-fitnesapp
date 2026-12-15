<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ClientInjuryRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'user_id' => 'required|exists:users,id',
            'injure_id' => 'required|exists:injures,id',
            'prevented_movements' => 'nullable|array',
            'prevented_movements.*' => 'nullable|integer|exists:exercise_movements,id',
            'reassessment_date' => 'nullable|date',
            'reassessment_status' => 'nullable|string|in:pending,done,overdue',
            'notes' => 'nullable|string|max:2000',
            'team_notes' => 'nullable|string',
            'doctor_notes' => 'nullable|string',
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
