<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Branch;
use App\Models\City;
use App\Models\Order;
use App\Models\Restaurant;
use App\Models\User;
use App\Support\WebsiteCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class BranchController extends Controller
{
    public function index()
    {
        $authResId = Auth::user()->restaurant_id;
        $onlyOwn = Auth::user()->branch_id;
        $cities = City::where('restaurant_id', $authResId)->get();
        $areas = Area::where('restaurant_id', $authResId)->get();

        // get() ki jagah paginate(10) use kiya
        $branches = Branch::where('restaurant_id', $authResId)
            ->when($onlyOwn, fn ($q) => $q->whereKey($onlyOwn))
            ->with(['city', 'users' => fn ($q) => $q->withRole('branch')])
            ->latest() // Nayi branches upar dikhane ke liye
            ->paginate(10);

        return view('restourent.branch.index', compact('branches', 'cities', 'areas'));
    }

    public function store(Request $request)
    {
        $authResId = Auth::user()->restaurant_id;

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'city_id' => 'required|exists:cities,id',
            'area_id' => 'required|array',
            'area_id.*' => 'exists:areas,id',
            'phone' => 'nullable|string|max:30',
            'location' => 'nullable|string|max:255',
            'opening_time' => 'nullable|date_format:H:i,H:i:s',
            'closing_time' => 'nullable|date_format:H:i,H:i:s|different:opening_time',
            'email' => 'required|email|unique:users,email,'.$request->user_id,
            'password' => $request->filled('edit_id') ? 'nullable|min:6' : 'required|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        }

        // --- AREA AVAILABILITY CHECK START ---
        $requestedAreas = $request->area_id; // Ye array hai [1, 2, 3]

        // Wo sari branches lein jo isi restaurant ki hain (Current branch ko chorr kar agar edit ho raha hai)
        $otherBranches = Branch::where('restaurant_id', $authResId)
            ->when($request->edit_id, function ($q) use ($request) {
                return $q->where('id', '!=', $request->edit_id);
            })
            ->get();

        foreach ($otherBranches as $otherBranch) {
            // Database se area_ids nikaalein (array format mein casting ki wajah se ya manually decode kar ke)
            $existingAreas = is_array($otherBranch->area_id) ? $otherBranch->area_id : json_decode($otherBranch->area_id, true);

            if (! empty($existingAreas)) {
                // Check karein ke koi bhi requested area pehle se kisi aur branch ke paas to nahi
                $intersect = array_intersect($requestedAreas, $existingAreas);

                if (! empty($intersect)) {
                    // Pehle area ka naam nikaalein user ko dikhane ke liye
                    $areaName = Area::whereIn('id', $intersect)->pluck('name')->first();

                    return response()->json([
                        'errors' => ['area_id' => ["Area '$areaName' is already assigned to branch: {$otherBranch->name}"]],
                    ]);
                }
            }
        }
        // --- AREA AVAILABILITY CHECK END ---

        // 1. Save or Update Branch
        if ($request->filled('edit_id')) {
            $branch = Branch::where('restaurant_id', $authResId)->findOrFail($request->edit_id);
            $msg = ['success' => 'Branch and Login Details Updated', 'reload' => true];
        } else {
            $branch = new Branch;
            $branch->restaurant_id = $authResId;
            $msg = ['success' => 'Branch and Manager Created Successfully', 'reload' => true];
        }

        // Look the manager up before saving anything: it must belong to this branch.
        $manager = $request->filled('user_id')
            ? User::where('restaurant_id', $authResId)->where('branch_id', $branch->id)->withRole('branch')->findOrFail($request->user_id)
            : null;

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
        WebsiteCache::clearHomepage($authResId);

        // 2. Save or Update Manager User
        if ($manager) {
            $user = $manager;
        } else {
            $user = new User;
            $user->restaurant_id = $authResId;
            $user->branch_id = $branch->id;
        }

        $user->name ??= $request->name.' Manager';
        $user->email = $request->email;
        $user->status = $request->input('status', 'active');

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        // 3. Assign Role (Spatie)
        if (! $request->filled('edit_id')) {
            $user->assignRole('branch');
        }

        return response()->json($msg);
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
        $branch = $this->ownBranch($id);

        $orderQuery = Order::where('branch_id', $id);

        $stats = $this->orderStats($orderQuery);

        // Yahan paginate lagaya hai (10 orders per page)
        $recent_orders = $orderQuery->latest()->paginate(10);

        return view('restourent.branch.show', compact('branch', 'stats', 'recent_orders'));
    }

    public function showRestaurant($id)
    {
        // Restaurant aur uski branches ko find karein
        abort_unless(auth()->user()->hasRole('super-admin') || auth()->user()->restaurant_id === $id, 403);
        $restaurant = Restaurant::with('branches')->findOrFail($id);

        // Saari branches ki IDs nikalyein
        $branchIds = $restaurant->branches->pluck('id');
        $branchId = auth()->user()->branch_id;

        // Tamam branches ke orders ki query
        $orderQuery = Order::whereIn('branch_id', $branchId ? [$branchId] : $branchIds);

        $stats = $this->orderStats($orderQuery);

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
            abort_if(
                Order::where('branch_id', $branch->id)->unfinished()->exists(),
                422, 'This branch still has open orders. Finish or cancel them first.'
            );
            // Orders, attendance and staff records stay for the reports; only the logins stop working.
            User::where('branch_id', $branch->id)->update(['status' => 'inactive']);
            $branch->delete();
            WebsiteCache::clearHomepage($authResId);

            return response()->json(['success' => 'Branch removed. Its staff can no longer sign in.', 'reload' => true]);
        }

        return response()->json(['error' => 'Branch not found'], 404);
    }

    public function toggleClose(Request $request, $id)
    {
        $branch = $this->ownBranch($id);

        $isClosed = $request->boolean('is_closed') ? 1 : 0;
        $branch->is_closed = $isClosed;
        $branch->close_reason = $isClosed ? trim((string) $request->input('close_reason', '')) : null;
        $branch->save();

        WebsiteCache::clearHomepage($branch->restaurant_id);

        return response()->json([
            'status' => 'success',
            'is_closed' => $branch->is_closed,
            'close_reason' => $branch->close_reason,
            'message' => $isClosed ? 'Branch closed with reason saved.' : 'Branch reopened.',
        ]);
    }

    /** A branch the signed-in person may look at or change. */
    private function ownBranch($id): Branch
    {
        $user = Auth::user();
        abort_if($user->branch_id && (int) $id !== (int) $user->branch_id, 403, 'You can only manage your own branch.');

        return Branch::when(! $user->hasRole('super-admin'), fn ($q) => $q->where('restaurant_id', $user->restaurant_id))->findOrFail($id);
    }

    private function orderStats($orderQuery): array
    {
        return [
            'total_revenue' => (clone $orderQuery)->completed()->sum('total_amount'),
            'delivery_sales' => (clone $orderQuery)->completed()->where('order_type', 'delivery')->sum('total_amount'),
            'takeaway_sales' => (clone $orderQuery)->completed()->whereIn('order_type', ['takeaway', 'pickup'])->sum('total_amount'),
            'dine_in_sales' => (clone $orderQuery)->completed()->where('order_type', 'dine_in')->sum('total_amount'),
            'total_orders' => (clone $orderQuery)->count(),
            'cancelled_orders' => (clone $orderQuery)->where('order_status', 'cancelled')->count(),
            'estimated_loss' => (clone $orderQuery)->where('order_status', 'cancelled')->sum('total_amount'),
        ];
    }
}
