<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Subcategory;
use App\Support\ImageUpload;
use App\Support\WebsiteCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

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

        return view('restourent.subcategory.index', compact('Subcategory', 'categories'));
    }

    public function store(Request $request)
    {
        $authRestaurantId = Auth::user()->restaurant_id;

        $validator = Validator::make($request->all(), [
            'name' => [
                'required',
                'string',
                'max:255',
                // Rule: Subcategory name unique hona chahiye sirf is restaurant ke liye
                Rule::unique('subcategories')->where(function ($query) use ($authRestaurantId) {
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

            'sort_order' => 'nullable|integer|min:0|max:9999',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:8192',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        }

        $authRestaurantId = Auth::user()->restaurant_id;

        if (! $authRestaurantId) {
            return response()->json(['error' => 'Restaurant ID not found for this user.'], 403);
        }

        if ($request->filled('edit_id')) {
            $subcat = Subcategory::where('id', $request->edit_id)
                ->where('restaurant_id', $authRestaurantId)
                ->firstOrFail();
            $msg = ['success' => 'Subcategory Updated Successfully', 'reload' => true];
        } else {
            $subcat = new Subcategory;
            $msg = ['success' => 'Subcategory Created Successfully', 'reload' => true];
        }

        $subcat->restaurant_id = $authRestaurantId; // Backend se auto-pick
        $subcat->category_id = $request->category_id;
        $subcat->name = $request->name;
        $subcat->sort_order = $request->sort_order ?? 0;

        if ($request->hasFile('image')) {
            if ($subcat->image && file_exists(public_path('restaurant/subcategories/'.$subcat->image))) {
                unlink(public_path('restaurant/subcategories/'.$subcat->image));
            }

            $subcat->image = ImageUpload::save($request->file('image'), 'restaurant/subcategories');
        }

        $subcat->save();
        WebsiteCache::clearHomepage($authRestaurantId);

        return response()->json($msg);
    }

    public function delete($id)
    {
        $authRestaurantId = Auth::user()->restaurant_id;
        $subcat = Subcategory::where('id', $id)->where('restaurant_id', $authRestaurantId)->first();

        if ($subcat) {
            Product::withTrashed()->where('subcategory_id', $subcat->id)->update(['subcategory_id' => null]);
            $subcat->delete();
            WebsiteCache::clearHomepage($authRestaurantId);

            return response()->json(['success' => 'Subcategory Deleted Successfully', 'reload' => true]);
        }

        return response()->json(['error' => 'Subcategory Not Found']);
    }
}
