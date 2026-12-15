<?php

namespace App\Http\Controllers;

use App\Models\ClientObservation;
use App\Models\User;
use Illuminate\Http\Request;

class ClientObservationController extends Controller
{
    public function store(Request $request, $userId)
    {
        User::where('user_type', 'user')->findOrFail($userId);
        $data = $request->validate([
            'body' => 'required|string',
            'related_program' => 'nullable|in:workout,diet,other',
        ]);
        ClientObservation::create([
            'user_id' => $userId,
            'created_by' => auth()->id(),
            'body' => $data['body'],
            'related_program' => $data['related_program'] ?? null,
        ]);

        return redirect()->route('users.show', [$userId, 'observations'])
            ->withSuccess(__('message.save_form', ['form' => __('message.observation')]));
    }

    public function update(Request $request, $userId, $id)
    {
        $row = ClientObservation::where('user_id', $userId)->findOrFail($id);
        $data = $request->validate([
            'body' => 'required|string',
            'related_program' => 'nullable|in:workout,diet,other',
        ]);
        $row->fill($data)->save();

        return redirect()->route('users.show', [$userId, 'observations'])
            ->withSuccess(__('message.update_form', ['form' => __('message.observation')]));
    }

    public function destroy($userId, $id)
    {
        ClientObservation::where('user_id', $userId)->findOrFail($id)->delete();

        return redirect()->route('users.show', [$userId, 'observations'])
            ->withSuccess(__('message.delete_form', ['form' => __('message.observation')]));
    }
}
