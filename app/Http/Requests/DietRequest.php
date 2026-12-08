<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class DietRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'user_id' => 'nullable|exists:users,id',
            'categorydiet_id' => 'nullable|exists:category_diets,id',
            'total_time' => 'required|numeric|min:1',
            'status' => 'required|in:active,inactive',
            'is_featured' => 'nullable|in:yes,no',
            'visibility' => 'nullable|in:public,private',
            'is_premium' => 'nullable',
            'calories' => 'nullable|numeric|min:0',
            'carbs' => 'nullable|numeric|min:0',
            'protein' => 'nullable|numeric|min:0',
            'fat' => 'nullable|numeric|min:0',
            'servings' => 'nullable|numeric|min:0',
            'meals' => 'required|array|min:1',
            'meals.*.name' => 'required|string|max:255',
            'meals.*.foods' => 'nullable|array',
            'meals.*.foods.*.food_id' => 'nullable|exists:foods,id',
            'meals.*.foods.*.grams' => 'nullable|numeric|min:0',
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
