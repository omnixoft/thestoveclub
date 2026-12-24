<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use App\Models\RestaurantBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RestaurantBannerController extends Controller
{
    public function index()
    {
        $banners = RestaurantBanner::with('restaurant')->get();
        $restaurants = Restaurant::all();

        return view('restourent.website_banners.index', compact('restaurants', 'banners'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'restaurant_id' => 'required|exists:restaurants,id',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:4096',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        }

        // Edit or Create
        if ($request->has('edit_id') && $request->edit_id != null) {
            $banner = RestaurantBanner::find($request->edit_id);
            $msg = [
                'success' => 'Banner Updated Successfully',
                'reload' => true,
            ];
        } else {
            $banner = new RestaurantBanner;
            $msg = [
                'success' => 'Banner Created Successfully',
                'redirect' => route('Banners.home'),
            ];
        }

        $banner->restaurant_id = $request->restaurant_id;

        // Image upload
        if ($request->hasFile('image')) {
            // Delete old image if updating
            if ($banner->image && is_file(public_path('restaurant/banners/'.$banner->image))) {
                unlink(public_path('restaurant/banners/'.$banner->image));
            }

            $file = $request->file('image');
            $filename = time().'_'.uniqid().'.'.$file->extension();
            $destinationPath = public_path('restaurant/banners');

            if (! file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $file->move($destinationPath, $filename);
            $banner->image = $filename;
        }

        $banner->save();

        return response()->json($msg);
    }

    // Optional: Delete banner
    public function delete($id)
    {
        $banner = RestaurantBanner::find($id);
        if ($banner) {
            if ($banner->image && is_file(public_path('restaurant/banners/'.$banner->image))) {
                unlink(public_path('restaurant/banners/'.$banner->image));
            }
            $banner->delete();

            return response()->json(['success' => 'Banner Deleted Successfully', 'reload' => true]);
        }

        return response()->json(['error' => 'Banner not found'], 404);
    }
}
