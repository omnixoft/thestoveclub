<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\User;
use App\Models\City;
use App\Models\Area;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class BranchController extends Controller
{
   public function index()
{
    $authResId = Auth::user()->restaurant_id;
    $cities = City::where('restaurant_id', $authResId)->get();
    $areas = Area::where('restaurant_id', $authResId)->get();
    
    // get() ki jagah paginate(10) use kiya
    $branches = Branch::where('restaurant_id', $authResId)
                      ->with(['city', 'users'])
                      ->latest() // Nayi branches upar dikhane ke liye
                      ->paginate(10);

    return view("restourent.branch.index", compact('branches', 'cities', 'areas'));
}

    // public function store(Request $request)
    // {
    //     $authResId = Auth::user()->restaurant_id;

    //     $validator = Validator::make($request->all(), [
    //         'name'     => 'required|string|max:255',
    //         'city_id'  => 'required|exists:cities,id',
    //         'area_id'  => 'required|exists:areas,id',
    //         'email'    => 'required|email|unique:users,email,' . $request->user_id,
    //         'password' => $request->filled('edit_id') ? 'nullable|min:6' : 'required|min:6',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json(['errors' => $validator->errors()]);
    //     }

    //     // 1. Save or Update Branch
    //     if($request->filled('edit_id')){
    //         $branch = Branch::findOrFail($request->edit_id);
    //         $msg = ['success' => 'Branch and Login Details Updated', 'reload' => true];
    //     } else {
    //         $branch = new Branch();
    //         $branch->restaurant_id = $authResId;
    //         $msg = ['success' => 'Branch and Manager Created Successfully', 'reload' => true];
    //     }

    //     $branch->name = $request->name;
    //     $branch->city_id = $request->city_id;
    //     $branch->area_id = $request->area_id;
    //     $branch->Location = $request->address;
    //     $branch->phone = $request->phone;
    //     $branch->save();

    //     // 2. Save or Update Manager User
    //     if($request->filled('user_id')){
    //         $user = User::findOrFail($request->user_id);
    //     } else {
    //         $user = new User();
    //         $user->restaurant_id = $authResId;
    //         $user->branch_id = $branch->id;
    //     }

    //     $user->name = $request->name . " Manager";
    //     $user->email = $request->email;
        
    //     if ($request->filled('password')) {
    //         $user->password = Hash::make($request->password);
    //     }
    //     $user->save();

    //     // 3. Assign Role (Spatie)
    //     if (!$request->filled('edit_id')) {
    //         $user->assignRole('branch');
    //     }

    //     return response()->json($msg);
    // }


public function store(Request $request)
{
    $authResId = Auth::user()->restaurant_id;

    $validator = Validator::make($request->all(), [
        'name'      => 'required|string|max:255',
        'city_id'   => 'required|exists:cities,id',
        'area_id'   => 'required|array',
        'area_id.*' => 'exists:areas,id', 
        'email'     => 'required|email|unique:users,email,' . $request->user_id,
        'password'  => $request->filled('edit_id') ? 'nullable|min:6' : 'required|min:6',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()]);
    }

    // --- AREA AVAILABILITY CHECK START ---
    $requestedAreas = $request->area_id; // Ye array hai [1, 2, 3]
    
    // Wo sari branches lein jo isi restaurant ki hain (Current branch ko chorr kar agar edit ho raha hai)
    $otherBranches = Branch::where('restaurant_id', $authResId)
        ->when($request->edit_id, function($q) use ($request) {
            return $q->where('id', '!=', $request->edit_id);
        })
        ->get();

    foreach ($otherBranches as $otherBranch) {
        // Database se area_ids nikaalein (array format mein casting ki wajah se ya manually decode kar ke)
        $existingAreas = is_array($otherBranch->area_id) ? $otherBranch->area_id : json_decode($otherBranch->area_id, true);
        
        if (!empty($existingAreas)) {
            // Check karein ke koi bhi requested area pehle se kisi aur branch ke paas to nahi
            $intersect = array_intersect($requestedAreas, $existingAreas);
            
            if (!empty($intersect)) {
                // Pehle area ka naam nikaalein user ko dikhane ke liye
                $areaName = \App\Models\Area::whereIn('id', $intersect)->pluck('name')->first();
                return response()->json([
                    'errors' => ['area_id' => ["Area '$areaName' is already assigned to branch: {$otherBranch->name}"]]
                ]);
            }
        }
    }
    // --- AREA AVAILABILITY CHECK END ---

    // 1. Save or Update Branch
    if($request->filled('edit_id')){
        $branch = Branch::findOrFail($request->edit_id);
        $msg = ['success' => 'Branch and Login Details Updated', 'reload' => true];
    } else {
        $branch = new Branch();
        $branch->restaurant_id = $authResId;
        $msg = ['success' => 'Branch and Manager Created Successfully', 'reload' => true];
    }

    $branch->name = $request->name;
    $branch->city_id = $request->city_id;
    $branch->area_id = json_encode($request->area_id);
    $branch->location = $request->location ?? $request->address;
    $branch->phone = $request->phone;
    $branch->opening_time = $request->input('opening_time') ?: '19:00:00';
    $branch->closing_time = $request->input('closing_time') ?: '02:00:00';
    $branch->extra_delivery_fee = max(0, (int) $request->input('extra_delivery_fee', 0));
    $branch->is_closed = $request->boolean('is_closed') ? 1 : 0;
    $branch->close_reason = $request->boolean('is_closed') ? $request->close_reason : null;
    $branch->save();
    \App\Support\WebsiteCache::clearHomepage($authResId);

    // 2. Save or Update Manager User
    if($request->filled('user_id')){
        $user = User::findOrFail($request->user_id);
    } else {
        $user = new User();
        $user->restaurant_id = $authResId;
        $user->branch_id = $branch->id;
    }

    $user->name = $request->name . " Manager";
    $user->email = $request->email;
    $user->status = $request->input('status', 'active');
    
    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }
    $user->save();

    // 3. Assign Role (Spatie)
    if (!$request->filled('edit_id')) {
        $user->assignRole('branch');
    }

    return response()->json($msg);
}
    public function updatePrinterStatus() {
    $user = auth()->user();
    
    // Check if user has a branch
    if($user->branch) {
        $user->branch->update([
            'printer_setup_done' => 1
        ]);
        return response()->json(['success' => true]);
    }
    
    return response()->json(['success' => false], 403);
}

public function getPrinterSettings()
{
    $user = auth()->user();

    if ($user->branch_id && $user->branch) {
        return response()->json([
            'success' => true,
            'paper_width' => $user->branch->paper_width ?? '80mm',
            'printer_name' => $user->branch->printer_name ?? '',
            'setup_done' => (bool) $user->branch->printer_setup_done,
        ]);
    }

    return response()->json(['success' => true, 'setup_done' => false]);
}

public function savePrinterSettings(Request $request)
{
    $request->validate([
        'paper_width' => 'required|in:58mm,80mm',
        'printer_name' => 'nullable|string|max:120',
    ]);

    $user = auth()->user();
    $payload = [
        'paper_width' => $request->paper_width,
        'printer_name' => $request->printer_name,
        'printer_setup_done' => 1,
    ];

    if ($user->branch_id && $user->branch) {
        $user->branch->update($payload);
    }

    return response()->json([
        'success' => true,
        'message' => 'Printer settings saved successfully.',
        'settings' => $payload,
    ]);
}


public function show($id)
{
    $user = auth()->user();
    $branch = \App\Models\Branch::where('restaurant_id', $user->restaurant_id)
                                ->where('id', $id)
                                ->firstOrFail();

    $orderQuery = \App\Models\Order::where('branch_id', $id);

    $stats = [
        'total_revenue'   => (clone $orderQuery)->where('order_status', 'delivered')->sum('total_amount'),
        'delivery_sales'  => (clone $orderQuery)->where('order_status', 'delivered')->where('order_type', 'delivery')->sum('total_amount'),
        'takeaway_sales'  => (clone $orderQuery)->where('order_status', 'delivered')->where('order_type', 'takeaway')->sum('total_amount'),
        'total_orders'    => (clone $orderQuery)->count(),
        'cancelled_orders'=> (clone $orderQuery)->where('order_status', 'cancelled')->count(),
        'estimated_loss'  => (clone $orderQuery)->where('order_status', 'cancelled')->sum('total_amount'),
    ];

    // Yahan paginate lagaya hai (10 orders per page)
    $recent_orders = $orderQuery->latest()->paginate(10);

    return view('restourent.branch.show', compact('branch', 'stats', 'recent_orders'));
}


public function showRestaurant($id)
{
    // Restaurant aur uski branches ko find karein
    $restaurant = \App\Models\Restaurant::with('branches')->findOrFail($id);
    
    // Saari branches ki IDs nikalyein
    $branchIds = $restaurant->branches->pluck('id');

    // Tamam branches ke orders ki query
    $orderQuery = \App\Models\Order::whereIn('branch_id', $branchIds);

    $stats = [
        'total_revenue'   => (clone $orderQuery)->where('order_status', 'delivered')->sum('total_amount'),
        'delivery_sales'  => (clone $orderQuery)->where('order_status', 'delivered')->where('order_type', 'delivery')->sum('total_amount'),
        'takeaway_sales'  => (clone $orderQuery)->where('order_status', 'delivered')->where('order_type', 'takeaway')->sum('total_amount'),
        'total_orders'    => (clone $orderQuery)->count(),
        'cancelled_orders'=> (clone $orderQuery)->where('order_status', 'cancelled')->count(),
        'estimated_loss'  => (clone $orderQuery)->where('order_status', 'cancelled')->sum('total_amount'),
    ];

    // Tamam branches ke recent orders
    $recent_orders = $orderQuery->with('branch')->latest()->paginate(15);
    return view('user.show', compact('restaurant', 'stats', 'recent_orders'));
}

public function delete($id)
{
    $authResId = Auth::user()->restaurant_id;

    // Branch dhoondein aur ensure karein ke ye isi restaurant ki hai
    $branch = Branch::where('id', $id)
                    ->where('restaurant_id', $authResId)
                    ->first();

    if ($branch) {
        // 1. Is branch se linked users (managers) delete karein
        // Note: Agar aap manager ka record rakhna chahte hain to delete na karein
        \App\Models\User::where('branch_id', $branch->id)->delete();

        // 2. Branch delete karein
        $branch->delete();

        return response()->json(['success' => 'Branch and Manager deleted successfully', 'reload' => true]);
    }

    return response()->json(['error' => 'Branch not found'], 404);
}

public function toggleClose(Request $request, $id)
{
    $authResId = Auth::user()->restaurant_id;
    $branch = Branch::where('restaurant_id', $authResId)->where('id', $id)->firstOrFail();

    $isClosed = $request->boolean('is_closed') ? 1 : 0;
    $branch->is_closed = $isClosed;
    $branch->close_reason = $isClosed ? trim((string) $request->input('close_reason', '')) : null;
    $branch->save();

    \App\Support\WebsiteCache::clearHomepage($authResId);

    return response()->json([
        'status' => 'success',
        'is_closed' => $branch->is_closed,
        'close_reason' => $branch->close_reason,
        'message' => $isClosed ? 'Branch closed with reason saved.' : 'Branch reopened.',
    ]);
}
}