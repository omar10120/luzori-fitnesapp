<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\PackageResource;
use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function getList(Request $request)
    {
        $package = Package::where('status', 'active')->availableForUser();

        $package->when(request('name'), function ($q) {
            return $q->where('name', 'LIKE', '%' . request('name') . '%');
        });

        $per_page = config('constant.PER_PAGE_LIMIT');
        if ($request->has('per_page') && !empty($request->per_page)) {
            if (is_numeric($request->per_page)) {
                $per_page = $request->per_page;
            }
            if ($request->per_page == -1) {
                $per_page = $package->count();
            }
        }

        $package = $package->orderBy('name', 'asc')->paginate($per_page);
        $items = PackageResource::collection($package);

        return json_custom_response([
            'pagination' => json_pagination_response($items),
            'data' => $items,
        ]);
    }
}
