<?php

namespace App\Http\Controllers;

use App\DataTables\ClientGeneralFileDataTable;
use App\Helpers\AuthHelper;
use App\Models\ClientGeneralFile;
use Illuminate\Http\Request;

class ClientGeneralFileController extends Controller
{
    public function index(ClientGeneralFileDataTable $dataTable)
    {
        $auth_user = AuthHelper::authSession();
        if (!$auth_user->can('user-list')) {
            return redirect()->back()->withErrors(__('message.permission_denied_for_account'));
        }

        $pageTitle = __('message.client_general_files');
        $assets = ['data-table'];
        $headerAction = $auth_user->can('user-add')
            ? '<a href="'.route('client-general-file.create').'" class="btn btn-sm btn-dark text-warning">+ '.__('message.create').'</a>'
            : '';

        return $dataTable->render('global.datatable', compact('pageTitle', 'auth_user', 'assets', 'headerAction'));
    }

    public function create()
    {
        $pageTitle = __('message.add_form_title', ['form' => __('message.client_general_file')]);

        return view('client_general_file.form', compact('pageTitle'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['created_by'] = auth()->id();
        $row = ClientGeneralFile::create($data);

        if ($request->hasFile('file')) {
            $row->addMediaFromRequest('file')->toMediaCollection('general_file');
            $media = $row->getFirstMedia('general_file');
            $row->update([
                'file_name' => $media?->file_name,
                'file_path' => $media?->getPathRelativeToRoot(),
                'type' => $data['type'] ?: $media?->mime_type,
            ]);
        }

        return redirect()->route('client-general-file.index')
            ->withSuccess(__('message.save_form', ['form' => __('message.client_general_file')]));
    }

    public function edit($id)
    {
        $data = ClientGeneralFile::findOrFail($id);
        $pageTitle = __('message.update_form_title', ['form' => __('message.client_general_file')]);

        return view('client_general_file.form', compact('data', 'id', 'pageTitle'));
    }

    public function update(Request $request, $id)
    {
        $row = ClientGeneralFile::findOrFail($id);
        $data = $this->validated($request);
        $row->fill($data)->save();

        if ($request->hasFile('file')) {
            $row->clearMediaCollection('general_file');
            $row->addMediaFromRequest('file')->toMediaCollection('general_file');
            $media = $row->getFirstMedia('general_file');
            $row->update([
                'file_name' => $media?->file_name,
                'file_path' => $media?->getPathRelativeToRoot(),
                'type' => $data['type'] ?: $media?->mime_type,
            ]);
        }

        return redirect()->route('client-general-file.index')
            ->withSuccess(__('message.update_form', ['form' => __('message.client_general_file')]));
    }

    public function destroy($id)
    {
        $row = ClientGeneralFile::findOrFail($id);
        $row->clearMediaCollection('general_file');
        $row->delete();
        $message = __('message.delete_form', ['form' => __('message.client_general_file')]);
        if (request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message]);
        }

        return redirect()->back()->withSuccess($message);
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'program' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:100',
            'status' => 'nullable|in:active,inactive',
            'file' => 'nullable|file|max:20480',
        ]);
        $data['status'] = $data['status'] ?? 'active';

        return $data;
    }
}
