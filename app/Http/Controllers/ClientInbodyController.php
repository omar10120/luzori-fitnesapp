<?php

namespace App\Http\Controllers;

use App\Models\ClientInbodyRecord;
use App\Models\User;
use Illuminate\Http\Request;

class ClientInbodyController extends Controller
{
    public function store(Request $request, $userId)
    {
        User::where('user_type', 'user')->findOrFail($userId);
        $data = $request->validate([
            'recorded_at' => 'nullable|date',
            'weight' => 'nullable|numeric',
            'body_fat' => 'nullable|numeric',
            'muscle_mass' => 'nullable|numeric',
            'bmi' => 'nullable|numeric',
            'visceral_fat' => 'nullable|numeric',
            'notes' => 'nullable|string',
        ]);
        ClientInbodyRecord::create(array_merge($data, [
            'user_id' => $userId,
            'created_by' => auth()->id(),
            'recorded_at' => $data['recorded_at'] ?? now()->toDateString(),
        ]));

        return redirect()->route('users.show', [$userId, 'inbody'])
            ->withSuccess(__('message.save_form', ['form' => __('message.inbody')]));
    }

    public function destroy($userId, $id)
    {
        ClientInbodyRecord::where('user_id', $userId)->findOrFail($id)->delete();

        return redirect()->route('users.show', [$userId, 'inbody'])
            ->withSuccess(__('message.delete_form', ['form' => __('message.inbody')]));
    }
}
