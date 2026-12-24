<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Branch;
use App\Models\City;
use App\Models\RestaurantArea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CityController extends Controller
{
    public function index()
    {
        $authResId = Auth::user()->restaurant_id;

        // Sabhi cities dikhane ke liye
        $cities = City::where('restaurant_id', $authResId)->get();

        return view('restourent.city.index', compact('cities'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('cities')->ignore($request->edit_id),
            ],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        }

        if ($request->filled('edit_id')) {
            $city = City::where('restaurant_id', Auth::user()->restaurant_id)->findOrFail($request->edit_id);
            $msg = ['success' => 'City Updated Successfully', 'reload' => true];
        } else {
            $city = new City;
            $msg = ['success' => 'City Created Successfully', 'reload' => true];
        }
        $authResId = Auth::user()->restaurant_id;

        $city->name = $request->name;
        $city->restaurant_id = $authResId;
        $city->save();

        return response()->json($msg);
    }

    public function delete($id)
    {
        $city = City::where('restaurant_id', Auth::user()->restaurant_id)->find($id);
        if ($city) {
            abort_if(
                Area::where('city_id', $city->id)->exists() || Branch::where('city_id', $city->id)->exists(),
                422, 'This city still has areas or a branch. Remove those first.'
            );
            $city->delete();

            return response()->json(['success' => 'City Deleted Successfully', 'reload' => true]);
        }

        return response()->json(['error' => 'City Not Found']);
    }

    public function getAreas($city_id)
    {
        // 'restaurantArea' relation ko eager load karein
        $areas = Area::with('restaurantArea')
            ->where('city_id', (int) $city_id)
            ->has('restaurantArea')
            ->get();

        if ($areas->isEmpty()) {
            return response()->json([], 200);
        }

        return response()->json($areas);
    }

    public function getDeliveryFee($area_id, Request $request)
    {
        $details = RestaurantArea::where('area_id', $area_id)->first();
        if (! $details) {
            return response()->json(['status' => 'error', 'message' => 'We do not deliver to this area yet.']);
        }
        $baseFee = (int) ($details?->delivery_fee ?? 0);
        $extraFee = 0;
        $isFar = false;

        if ($request->filled('branch_id')) {
            $branch = Branch::find($request->query('branch_id'));
            $address = $request->query('address');
            if ($branch && $branch->isAddressOrAreaFar($area_id, $address)) {
                $isFar = true;
                $areaExtra = (int) ($details?->extra_delivery_fee ?? 0);
                $branchExtra = (int) ($branch->extra_delivery_fee ?? 0);
                $extraFee = $areaExtra > 0 ? $areaExtra : $branchExtra;
            }
        }

        return response()->json([
            'status' => 'success',
            'delivery_fee' => $baseFee + $extraFee,
            'base_fee' => $baseFee,
            'extra_fee' => $extraFee,
            'is_far_branch' => $isFar,
        ]);
    }
}
