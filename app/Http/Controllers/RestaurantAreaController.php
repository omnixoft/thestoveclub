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

        return view("restourent.restaurant_area.index", compact('restaurantAreas', 'allAreas'));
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
                $resArea->delivery_time = $request->delivery_time;


        $resArea->save();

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