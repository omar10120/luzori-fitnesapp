<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserGraph;
use Illuminate\Http\Request;

class ClientWeightLogController extends Controller
{
    public function store(Request $request, $userId)
    {
        User::where('user_type', 'user')->findOrFail($userId);
        $data = $request->validate([
            'date' => 'required|date',
            'value' => 'required|numeric',
            'unit' => 'nullable|string|max:10',
        ]);

        UserGraph::create([
            'user_id' => $userId,
            'type' => 'weight',
            'value' => $data['value'],
            'unit' => $data['unit'] ?? 'kg',
            'date' => $data['date'],
        ]);

        return redirect()->route('users.show', [$userId, 'weight-log'])
            ->withSuccess(__('message.save_form', ['form' => __('message.weight_log')]));
    }

    public function destroy($userId, $id)
    {
        UserGraph::where('user_id', $userId)->where('type', 'weight')->findOrFail($id)->delete();

        return redirect()->route('users.show', [$userId, 'weight-log'])
            ->withSuccess(__('message.delete_form', ['form' => __('message.weight_log')]));
    }
}
