<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Branch;
use App\Models\City;
use App\Models\RestaurantArea;
use App\Support\WebsiteCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AreaController extends Controller
{
    public function getAllAreasCoords()
    {
        // Sirf wahi areas dein jin ke pas lat/lng maujood ho
        return Area::whereNotNull('latitude')->whereNotNull('longitude')->get(['id', 'name', 'city_id', 'latitude', 'longitude']);
    }

    public function index()
    {
        $authResId = Auth::user()->restaurant_id;

        // Sirf login restaurant ki cities
        $cities = City::where('restaurant_id', $authResId)->get();

        // Sirf login restaurant ke areas + city relationship
        $areas = Area::with('city')
            ->where('restaurant_id', $authResId)
            ->get();

        return view('restourent.area.index', compact('areas', 'cities'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'city_id' => 'required|exists:cities,id',
            'name' => [
                'required',
                'string',
                'max:255',
                // Unique check: Ek city mein same area name dobara na ho
                Rule::unique('areas')->where(function ($query) use ($request) {
                    return $query->where('city_id', $request->city_id);
                })->ignore($request->edit_id),
            ],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        }

        if ($request->filled('edit_id')) {
            $area = Area::where('restaurant_id', Auth::user()->restaurant_id)->findOrFail($request->edit_id);
            $msg = ['success' => 'Area Updated Successfully', 'reload' => true];
        } else {
            $area = new Area;
            $msg = ['success' => 'Area Created Successfully', 'reload' => true];
        }
        $authResId = Auth::user()->restaurant_id;
        $area->city_id = $request->city_id;
        $area->name = $request->name;
        $area->latitude = $request->latitude;
        $area->longitude = $request->longitude;
        $area->restaurant_id = $authResId;
        $area->save();

        return response()->json($msg);
    }

    public function delete($id)
    {
        $area = Area::where('restaurant_id', Auth::user()->restaurant_id)->find($id);
        if ($area) {
            $branch = Branch::where('restaurant_id', $area->restaurant_id)->get()->first(fn (Branch $b) => $b->servesAreaNormally($area->id));
            abort_if($branch !== null, 422, "This area belongs to {$branch?->name}. Remove it from the branch first.");
            RestaurantArea::where('area_id', $area->id)->delete();
            $area->delete();
            WebsiteCache::clearHomepage($area->restaurant_id);

            return response()->json(['success' => 'Area Deleted Successfully', 'reload' => true]);
        }

        return response()->json(['error' => 'Area Not Found']);
    }
}
