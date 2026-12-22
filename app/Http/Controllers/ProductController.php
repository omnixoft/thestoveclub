<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductAddon;
use App\Models\Restaurant;
use App\Models\Subcategory;
use App\Support\ImageUpload;
use App\Support\WebsiteCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index()
    {
        $authRestaurantId = Auth::user()->restaurant_id;

        // Sirf login restaurant ke products dikhayein
        $Product = Product::with(['category', 'addons', 'subcategory'])
            ->where('restaurant_id', $authRestaurantId)
            ->latest()
            ->get();

        return view('restourent.product.index', compact('Product'));
    }

    public function create()
    {
        $authRestaurantId = Auth::user()->restaurant_id;

        if (! $authRestaurantId) {
            return redirect()->back()->with('error', 'No Restaurant linked to this account.');
        }

        // Sirf is restaurant ki categories load karein
        $categories = Category::where('restaurant_id', $authRestaurantId)->get();

        return view('restourent.product.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $authRestaurantId = Auth::user()->restaurant_id;
        $editId = $request->edit_id ?? $request->id;
        $categoryId = $request->category_id; // Category ID ko variable mein le lein

        $validator = Validator::make($request->all(), [
            'category_id' => 'required',
            'name' => [
                'required',
                Rule::unique('products')->where(function ($query) use ($authRestaurantId, $categoryId) {
                    return $query->where('restaurant_id', $authRestaurantId)
                        ->where('category_id', $categoryId); // Ab ye category wise check karega
                })->ignore($editId),
            ],
            'price' => 'required|numeric',
            'image' => $editId ? 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:8192' : 'required|image|mimes:jpg,jpeg,png,webp,gif|max:8192',
            'veg_nonveg' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        }

        // 2. Product Create or Update
        if ($editId) {
            $product = Product::where('id', $editId)
                ->where('restaurant_id', $authRestaurantId)
                ->firstOrFail();
            $msg = ['success' => 'Product Updated Successfully', 'reload' => true];
        } else {
            $product = new Product;
            $msg = ['success' => 'Product Created Successfully', 'reload' => route('Product.home')];
        }
        // 3. Set Product Data
        $product->restaurant_id = $authRestaurantId;
        $product->category_id = $request->category_id;
        $product->name = $request->name;
        $product->slug = Str::slug($request->name);
        $product->price = $request->price;
        $product->description = $request->description;
        $product->veg_nonveg = $request->veg_nonveg;
        $product->is_available = $request->has('is_available') ? 1 : 0;

        // 4. Image Handling
        if ($request->hasFile('image')) {
            $path = public_path('restaurant_images/product');
            // Delete old image if exists
            if (! empty($product->image) && file_exists($path.'/'.$product->image)) {
                @unlink($path.'/'.$product->image);
            }

            $product->image = ImageUpload::save($request->image, 'restaurant_images/product');
        }
        $variantsData = [];
        if ($request->has('variant_name')) {
            foreach ($request->variant_name as $key => $name) {
                if (! empty($name)) {
                    $variantsData[] = [
                        'name' => $name,
                        'price' => $request->variant_price[$key] ?? 0,
                    ];
                }
            }
        }
        $product->variants = $variantsData;

        // 2. Options Logic (Soft Drinks)
        $optionsData = [];
        if ($request->has('option_name')) {
            foreach ($request->option_name as $name) {
                if (! empty($name)) {
                    $optionsData[] = $name;
                }
            }
        }
        $product->options = $optionsData;

        $product->save();

        WebsiteCache::clearHomepage($authRestaurantId);

        // 5. Addons Logic
        if ($request->edit_id) {
            ProductAddon::where('product_id', $product->id)->delete();
        }

        if ($request->has('addon_name')) {
            foreach ($request->addon_name as $key => $addonName) {
                if (! empty($addonName)) {
                    $addon = new ProductAddon;
                    $addon->product_id = $product->id;
                    $addon->name = $addonName;
                    $addon->price = $request->addon_price[$key] ?? 0;
                    $addon->save();
                }
            }
        }

        return response()->json($msg);
    }

    public function updateStatus(Request $request)
    {
        $product = Product::where('restaurant_id', Auth::user()->restaurant_id)->find($request->product_id);
        if ($product) {
            $product->is_available = $request->status;
            $product->save();

            WebsiteCache::clearHomepage($product->restaurant_id);

            return response()->json(['success' => true, 'message' => 'Status updated successfully!']);
        }

        return response()->json(['success' => false, 'message' => 'Product not found.'], 404);
    }

    public function edit($id)
    {
        $authRestaurantId = Auth::user()->restaurant_id;

        if (! $authRestaurantId) {
            return redirect()->back()->with('error', 'No Restaurant linked to this account.');
        }

        $product = Product::where('id', $id)
            ->where('restaurant_id', $authRestaurantId)
            ->firstOrFail();

        $categories = Category::where('restaurant_id', $authRestaurantId)->get();

        $subcategories = Subcategory::where('category_id', $product->category_id)->get();

        return view('restourent.product.edit', compact(
            'product',
            'categories',
            'subcategories'
        ));
    }

    public function delete($id)
    {
        $authRestaurantId = Auth::user()->restaurant_id;

        // Pehle product dhoondein aur ensure karein ke ye isi restaurant ka hai
        $product = Product::where('id', $id)
            ->where('restaurant_id', $authRestaurantId)
            ->first();

        if ($product) {
            // 1. Image delete karein server se
            $path = public_path('restaurant_images/product/'.$product->image);
            if (! empty($product->image) && file_exists($path)) {
                @unlink($path);
            }

            // 2. Is product se linked Addons delete karein
            ProductAddon::where('product_id', $product->id)->delete();

            // 3. Product delete karein
            $product->delete();

            WebsiteCache::clearHomepage($authRestaurantId);

            return response()->json(['success' => 'Product Deleted Successfully', 'reload' => true]);
        }

        return response()->json(['error' => 'Product Not Found or Unauthorized'], 404);
    }
}
