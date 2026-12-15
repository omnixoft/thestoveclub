<?php
namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Area;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
class CityController extends Controller
{
    public function index()
    {
                $authResId = Auth::user()->restaurant_id;

        // Sabhi cities dikhane ke liye
        $cities = City::where('restaurant_id',$authResId)->get();
        return view("restourent.city.index", compact('cities'));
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

        if($request->filled('edit_id')){
            $city = City::findOrFail($request->edit_id);
            $msg = ['success' => 'City Updated Successfully', 'reload' => true];
        }
        else{
            $city = new City();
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
        $city = City::find($id);
        if ($city) {
            $city->delete();
            return response()->json(['success' => 'City Deleted Successfully', 'reload' => true]);
        }
        return response()->json(['error' => 'City Not Found']);
    }


public function getAreas($city_id) {
    // 'restaurantArea' relation ko eager load karein
    $areas = \App\Models\Area::with('restaurantArea')
                ->where('city_id', (int)$city_id)
                ->get();

    if ($areas->isEmpty()) {
        return response()->json([], 200);
    }

    return response()->json($areas);
}
public function getDeliveryFee($area_id) {
    // Current restaurant context zaroori hai agar multiple restaurants hain
    $details = \App\Models\RestaurantArea::where('area_id', $area_id)->first();

    if ($details) {
        return response()->json([
            'status' => 'success',
            'delivery_fee' => $details->delivery_fee // Ensure karein column name yahi hai
        ]);
    }

    return response()->json([
        'status' => 'error',
        'delivery_fee' => 0
    ], 404);
}
}