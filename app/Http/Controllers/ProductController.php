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
        $Product = Product::with(['category', 'subcategory', 'soldOutBranches:id,name'])
            ->where('restaurant_id', $authRestaurantId)
            ->orderBy('category_id')->inMenuOrder()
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

        $subcategories = Subcategory::where('restaurant_id', $authRestaurantId)->orderBy('sort_order')->get();

        return view('restourent.product.create', compact('categories', 'subcategories'));
    }

    public function store(Request $request)
    {
        $authRestaurantId = Auth::user()->restaurant_id;
        $editId = $request->edit_id ?? $request->id;
        $categoryId = $request->category_id; // Category ID ko variable mein le lein

        $validator = Validator::make($request->all(), [
            'category_id' => ['required', Rule::exists('categories', 'id')->where('restaurant_id', $authRestaurantId)],
            'subcategory_id' => ['nullable', Rule::exists('subcategories', 'id')->where('category_id', $categoryId)],
            'name' => [
                'required',
                Rule::unique('products')->where(function ($query) use ($authRestaurantId, $categoryId) {
                    return $query->where('restaurant_id', $authRestaurantId)
                        ->where('category_id', $categoryId) // Ab ye category wise check karega
                        ->whereNull('deleted_at');
                })->ignore($editId),
            ],
            'price' => 'required|numeric|min:1|max:999999',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'variant_name.*' => 'nullable|string|max:100|distinct:ignore_case',
            'variant_price.*' => 'nullable|required_with:variant_name.*|numeric|min:1|max:999999',
            'option_name.*' => 'nullable|string|max:100',
            'addon_name.*' => 'nullable|string|max:100',
            'addon_price.*' => 'nullable|required_with:addon_name.*|numeric|min:0|max:999999',
            'image' => $editId ? 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:8192' : 'required|image|mimes:jpg,jpeg,png,webp,gif|max:8192',
            'veg_nonveg' => 'required|in:veg,nonveg',
        ], [
            'variant_price.*.required_with' => 'Every size needs a price.',
            'variant_price.*.min' => 'A size price has to be at least Rs. 1.',
            'addon_price.*.required_with' => 'Every add-on needs a price. Use 0 if it is free.',
            'addon_price.*.min' => 'An add-on price cannot be negative.',
            'price.min' => 'The price has to be at least Rs. 1.',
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
        $product->subcategory_id = $request->subcategory_id;
        $product->sort_order = $request->integer('sort_order');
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

        // 5. Addons Logic
        // Kept add-ons keep their id, so carts that already hold them still work.
        $kept = [];
        foreach ($request->input('addon_name', []) as $key => $addonName) {
            if (! empty($addonName)) {
                $addon = ProductAddon::where('product_id', $product->id)->find($request->input("addon_id.$key")) ?? new ProductAddon;
                $addon->product_id = $product->id;
                $addon->name = $addonName;
                $addon->price = $request->addon_price[$key];
                $addon->save();
                $kept[] = $addon->id;
            }
        }
        ProductAddon::where('product_id', $product->id)->whereNotIn('id', $kept)->delete();
        WebsiteCache::clearHomepage($authRestaurantId);

        return response()->json($msg);
    }

    public function updateStatus(Request $request)
    {
        $product = Product::where('restaurant_id', Auth::user()->restaurant_id)->find($request->product_id);
        if ($product) {
            $product->setAvailable($request->boolean('status'), Auth::user()->branch_id);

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

        $subcategories = Subcategory::where('restaurant_id', $authRestaurantId)->orderBy('sort_order')->get();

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
            // Soft delete: old orders and reports still need the dish.
            $product->delete();

            WebsiteCache::clearHomepage($authRestaurantId);

            return response()->json(['success' => 'Product Deleted Successfully', 'reload' => true]);
        }

        return response()->json(['error' => 'Product Not Found or Unauthorized'], 404);
    }
}
