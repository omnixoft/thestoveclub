<?php

namespace App\Http\Controllers;

use App\Models\Subcategory;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class SubcategoryController extends Controller
{
    public function index()
    {
        $authRestaurantId = Auth::user()->restaurant_id;

        // Sirf login user ke restaurant ki categories dropdown ke liye
        $categories = Category::where('restaurant_id', $authRestaurantId)->get();

        // Sirf login user ke restaurant ki subcategories table ke liye
        $Subcategory = Subcategory::with('category')
            ->where('restaurant_id', $authRestaurantId)
            ->get();

        return view("restourent.subcategory.index", compact('Subcategory', 'categories'));
    }

    public function store(Request $request)
    {
            $authRestaurantId = Auth::user()->restaurant_id;

$validator = Validator::make($request->all(), [
    'name' => [
        'required',
        'string',
        'max:255',
        // Rule: Product name unique hona chahiye sirf is restaurant ke liye
        Rule::unique('products')->where(function ($query) use ($authRestaurantId) {
            return $query->where('restaurant_id', $authRestaurantId);
        })->ignore($request->edit_id), 
    ],
    
    'category_id' => [
        'required',
        // Security Check: Category table mein exist karni chahiye aur usi restaurant ki honi chahiye
        Rule::exists('categories', 'id')->where(function ($query) use ($authRestaurantId) {
            return $query->where('restaurant_id', $authRestaurantId);
        }),
    ],
    
    'sort_order' => 'required|integer|min:0',
]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        }

        $authRestaurantId = Auth::user()->restaurant_id;

        if (!$authRestaurantId) {
            return response()->json(['error' => 'Restaurant ID not found for this user.'], 403);
        }

        if ($request->filled('edit_id')) {
            $subcat = Subcategory::where('id', $request->edit_id)
                ->where('restaurant_id', $authRestaurantId)
                ->firstOrFail();
            $msg = ['success' => 'Subcategory Updated Successfully', 'reload' => true];
        } else {
            $subcat = new Subcategory();
            $msg = ['success' => 'Subcategory Created Successfully', 'reload' => true];
        }

        $subcat->restaurant_id = $authRestaurantId; // Backend se auto-pick
        $subcat->category_id = $request->category_id;
        $subcat->name = $request->name;
        $subcat->sort_order = $request->sort_order ?? 0;

        if ($request->hasFile('image')) {
            if ($subcat->image && file_exists(public_path('restaurant/subcategories/' . $subcat->image))) {
                unlink(public_path('restaurant/subcategories/' . $subcat->image));
            }

            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('restaurant/subcategories'), $imageName);
            $subcat->image = $imageName;
        }

        $subcat->save();
        return response()->json($msg);
    }

    public function delete($id)
    {
        $authRestaurantId = Auth::user()->restaurant_id;
        $subcat = Subcategory::where('id', $id)->where('restaurant_id', $authRestaurantId)->first();

        if ($subcat) {
            $subcat->delete();
            return response()->json(['success' => 'Subcategory Deleted Successfully', 'reload' => true]);
        }
        return response()->json(['error' => 'Subcategory Not Found']);
    }


    public function getSubcategories($category_id)
{
    // Sirf us category ki subcategories fetch karein
    $subcategories = \App\Models\Subcategory::where('category_id', $category_id)
                                            ->where('status', 1)
                                            ->get(['id', 'name']);

    return response()->json($subcategories);
}
}