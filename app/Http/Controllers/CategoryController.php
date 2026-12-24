<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Restaurant;
use App\Support\ImageUpload;
use App\Support\WebsiteCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        // Sirf login user ke restaurant ki categories dikhayein
        $authRestaurantId = Auth::user()->restaurant_id;

        $Category = Category::where('restaurant_id', $authRestaurantId)
            ->withCount('products')
            ->orderBy('sort_order', 'asc')
            ->get();

        return view('restourent.category.index', compact('Category'));
    }

    public function store(Request $request)
    {
        $authRestaurantId = Auth::user()->restaurant_id;

        $validator = Validator::make($request->all(), [
            'name' => [
                'required',
                'string',
                'max:255',
                // 'categories' table mein check karega
                Rule::unique('categories')->where(function ($query) use ($authRestaurantId) {
                    return $query->where('restaurant_id', $authRestaurantId);
                })->ignore($request->edit_id), // Update ke waqt khud ki ID ko ignore karega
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
            $category = Category::where('id', $request->edit_id)
                ->where('restaurant_id', $authRestaurantId)
                ->firstOrFail();
            $msg = ['success' => 'Category Updated Successfully', 'reload' => true];
        } else {
            $category = new Category;
            $category->status = 1;
            $msg = ['success' => 'Category Created Successfully', 'reload' => true];
        }

        // Automatic set restaurant_id from Auth
        $category->restaurant_id = $authRestaurantId;
        $category->name = $request->name;
        $category->sort_order = $request->sort_order ?? 0;

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($category->image && file_exists(public_path('restaurant/categories/'.$category->image))) {
                unlink(public_path('restaurant/categories/'.$category->image));
            }

            $category->image = ImageUpload::save($request->file('image'), 'restaurant/categories');
        }

        $category->save();
        WebsiteCache::clearHomepage($authRestaurantId);

        return response()->json($msg);
    }

    public function delete($id)
    {
        $authRestaurantId = Auth::user()->restaurant_id;
        $category = Category::where('id', $id)->where('restaurant_id', $authRestaurantId)->first();

        if ($category) {
            $dishes = $category->products()->count();
            abort_if($dishes > 0, 422, "\"{$category->name}\" still has $dishes dishes. Move or delete them first, or switch the section off to hide it.");
            // Dishes deleted earlier stay in old reports under this section, so keep the row and hide it.
            $category->products()->withTrashed()->exists() ? $category->update(['status' => 0]) : $category->delete();
            WebsiteCache::clearHomepage($authRestaurantId);

            return response()->json(['success' => 'Category Deleted Successfully', 'reload' => true]);
        }

        return response()->json(['error' => 'Category Not Found']);
    }

    public function updateStatus(Request $request)
    {
        $authRestaurantId = Auth::user()->restaurant_id;

        $category = Category::where('id', $request->category_id)
            ->where('restaurant_id', $authRestaurantId)
            ->first();

        if ($category) {
            $category->status = $request->status ? 1 : 0;
            $category->save();

            WebsiteCache::clearHomepage($authRestaurantId);

            return response()->json([
                'success' => true,
                'message' => $category->status
                    ? 'Category is now available.'
                    : 'Category is now unavailable. Its products are hidden from POS & website.',
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Category not found.'], 404);
    }
}
