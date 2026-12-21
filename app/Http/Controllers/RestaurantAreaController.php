<?php

namespace App\Http\Controllers;

use App\Models\RestaurantArea;
use App\Models\Area;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class RestaurantAreaController extends Controller
{
    public function index()
    {
        $authRestaurantId = Auth::user()->restaurant_id;

        // Sirf login restaurant ke areas aur unki details
        $restaurantAreas = RestaurantArea::with('area.city')
                            ->where('restaurant_id', $authRestaurantId)
                            ->get();

        // Dropdown ke liye saare areas (taake user select kar sake)
        $allAreas = Area::with('city')->orderBy('name', 'asc')->get();
        $branches = \App\Models\Branch::where('restaurant_id', $authRestaurantId)->get();

        return view("restourent.restaurant_area.index", compact('restaurantAreas', 'allAreas', 'branches'));
    }

    public function updateBranchExtraFee(Request $request)
    {
        $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'extra_delivery_fee' => 'required|numeric|min:0',
        ]);
        $authRestaurantId = Auth::user()->restaurant_id;
        $branch = \App\Models\Branch::where('restaurant_id', $authRestaurantId)->findOrFail($request->branch_id);
        $branch->extra_delivery_fee = (int) $request->extra_delivery_fee;
        $branch->save();
        \App\Support\WebsiteCache::clearHomepage($authRestaurantId);
        return response()->json(['status' => 'success', 'message' => 'Far-branch extra delivery fee updated!']);
    }

    public function store(Request $request)
    {
        $authRestaurantId = Auth::user()->restaurant_id;

        $validator = Validator::make($request->all(), [
            'area_id'      => [
                'required',
                // Unique check: Is restaurant ke liye yeh area pehle se add na ho
                Rule::unique('restaurant_areas')->where(function ($query) use ($authRestaurantId) {
                    return $query->where('restaurant_id', $authRestaurantId);
                })->ignore($request->edit_id),
            ],
            'delivery_fee' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        }

        if ($request->filled('edit_id')) {
            $resArea = RestaurantArea::where('id', $request->edit_id)
                                    ->where('restaurant_id', $authRestaurantId)
                                    ->firstOrFail();
            $msg = ['success' => 'Delivery Area Updated', 'reload' => true];
        } else {
            $resArea = new RestaurantArea();
            $resArea->restaurant_id = $authRestaurantId;
            $msg = ['success' => 'Delivery Area Added', 'reload' => true];
        }

        $resArea->area_id = $request->area_id;
        $resArea->delivery_fee = $request->delivery_fee;
        $resArea->extra_delivery_fee = max(0, (int) $request->input('extra_delivery_fee', 0));
        $resArea->duration = $request->input('duration', $request->input('delivery_time'));

        $resArea->save();
        \App\Support\WebsiteCache::clearHomepage($authRestaurantId);

        return response()->json($msg);
    }

    public function delete($id)
    {
        $authRestaurantId = Auth::user()->restaurant_id;
        $resArea = RestaurantArea::where('id', $id)->where('restaurant_id', $authRestaurantId)->first();

        if ($resArea) {
            $resArea->delete();
            return response()->json(['success' => 'Area Removed Successfully', 'reload' => true]);
        }
        return response()->json(['error' => 'Data Not Found']);
    }
}