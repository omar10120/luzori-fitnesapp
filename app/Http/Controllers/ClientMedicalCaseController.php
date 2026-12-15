<?php

namespace App\Http\Controllers;

use App\Models\ClientMedicalCase;
use App\Models\User;
use Illuminate\Http\Request;

class ClientMedicalCaseController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'added_to_whatsapp' => 'nullable|boolean',
            'note' => 'nullable|string',
            'doctor_note' => 'nullable|string',
            'reassessment_date' => 'nullable|date',
            'drugs' => 'nullable|string|max:500',
            'diseases' => 'nullable|array',
            'diseases.*' => 'nullable|string|max:191',
            'medical_tests' => 'nullable|string',
            'redirect' => 'nullable|string',
        ]);

        User::where('user_type', 'user')->findOrFail($data['user_id']);

        ClientMedicalCase::create([
            'user_id' => $data['user_id'],
            'created_by' => auth()->id(),
            'added_to_whatsapp' => (bool) ($data['added_to_whatsapp'] ?? false),
            'note' => $data['note'] ?? null,
            'doctor_note' => $data['doctor_note'] ?? null,
            'reassessment_date' => $data['reassessment_date'] ?? null,
            'drugs' => $data['drugs'] ?? null,
            'diseases' => $data['diseases'] ?? [],
            'medical_tests' => $data['medical_tests'] ?? null,
        ]);

        if (($data['redirect'] ?? '') === 'quick') {
            return redirect()->route('client-check-in.quick', ['user_id' => $data['user_id'], 'go' => 1])
                ->withSuccess(__('message.save_form', ['form' => __('message.medical_case')]));
        }

        return redirect()->route('users.show', [$data['user_id'], 'medical-case'])
            ->withSuccess(__('message.save_form', ['form' => __('message.medical_case')]));
    }
}
