<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class ClientReminderRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'user_id' => 'required|exists:users,id',
            'schedule_type' => 'required|string|max:50',
            'reminder_type_id' => 'nullable|exists:reminder_types,id',
            'reminder_date' => 'required|date',
            'reminder_time' => 'nullable|date_format:H:i',
            'repeat_every' => 'required|in:none,daily,weekly,monthly',
            'special_list' => 'nullable|string|max:100',
            'note' => 'nullable|string',
            'status' => 'required|in:pending,done,cancelled',
            'assigned_to' => 'nullable|exists:users,id',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $data = [
            'status' => true,
            'message' => $validator->errors()->first(),
            'all_message' => $validator->errors(),
        ];

        if ($this->ajax()) {
            throw new HttpResponseException(response()->json($data, 422));
        }

        throw new HttpResponseException(redirect()->back()->withInput()->with('errors', $validator->errors()));
    }
}
