<?php
namespace App\Http\Controllers;

use App\Models\Table;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use \App\Models\OrderItem;

use Stripe\Stripe;
use Stripe\PaymentIntent;
use App\Models\Payment;
use App\Models\Restaurant;
use App\Models\Branch;
class TableController extends Controller
{
    public function index()
    {
        $tables = Table::where('branch_id', Auth::user()->branch_id)->get();
        return view('restourent.branch.tables.index', compact('tables'));
    }

public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'table_name' => 'required|string|max:255',
        'seats'      => 'nullable|integer|min:1',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    // Use updateOrCreate for cleaner logic
    // This also ensures a user can't edit a table from another branch by spoofing edit_id
    $table = Table::updateOrCreate(
        [
            'id' => $request->edit_id,
            'branch_id' => Auth::user()->branch_id // Security: scope by branch
        ],
        [
            'restaurant_id' => Auth::user()->restaurant_id,
            'table_name'    => $request->table_name,
            'seats'         => $request->seats,
            // 'status' is handled by migration default or Waiter controller
        ]
    );

    $msg = $request->edit_id ? 'Table Updated Successfully' : 'Table Created Successfully';

    return response()->json(['success' => $msg, 'reload' => true]);
}

   public function delete($id)
{
    // Scoping by branch_id prevents cross-branch deletion
    $table = Table::where('id', $id)
                  ->where('branch_id', Auth::user()->branch_id)
                  ->first();

    if (!$table) {
        return response()->json(['error' => 'Table not found or unauthorized'], 404);
    }

    $table->delete();

    return response()->json(['success' => 'Table Deleted', 'reload' => true]);
}


 public function book(Request $request)
    {
        $request->validate([
            'table_id'      => 'required|exists:tables,id',
            'customer_name' => 'required|string|max:255',
            'customer_phone'=> 'nullable|string|max:20',
        ]);

        $table = Table::where('id', $request->table_id)
                      ->where('branch_id', Auth::user()->branch_id)
                      ->firstOrFail();

        if ($table->status !== 'available') {
            return response()->json(['status' => 'error', 'message' => 'Table is not available'], 422);
        }

        $table->update([
            'status'         => 'booked',
            'booking_type'   => 'walk_in', // সরাসরি আসা কাস্টমার
            'waiter_id'      => Auth::id(),
            'customer_name'  => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'note'           => $request->note,
            'booking_time'   => now(), // এখনই বুক করা হলো
            // 'last_booked_at' => now(),
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Table booked (Walk-in) successfully',
            'table'   => $table
        ]);
    }


    public function onlineBooking(Request $request)
{
    $request->validate([
        'table_id'     => 'required|exists:tables,id',
        'customer_name'=> 'required',
        'booking_time' => 'required|date|after:now',
    ]);

    $table = Table::findOrFail($request->table_id);

    // অনলাইন বুকিং লজিক
    $table->update([
        'status'        => 'booked',
        'booking_type'  => 'online', 
        'customer_name' => $request->customer_name,
        'booking_time'  => $request->booking_time, 
        'note'          => $request->note ?? 'Online Reservation',
    ]);

    return response()->json(['success' => 'Table reserved online!']);
}

public function releaseTable(Request $request)
{
    $table = Table::where('id', $request->table_id)
                  ->where('branch_id', Auth::user()->branch_id)
                  ->firstOrFail();

    // টেবিল রিসেট করা
    $table->update([
        'status'         => 'available',
        'booking_type'   => 'none',
        'waiter_id'      => null,
        'customer_name'  => null,
        'customer_phone' => null,
        'booking_time'   => null,
    ]);

    return response()->json(['status' => 'success', 'message' => 'Table is now available']);
}


// TableController.php mein products wala method
public function getProducts($category)
{
    $user = auth()->user();

    // Base Query with Eager Loading
    $query = Product::with(['subcategory']);

    if ($category === 'all') {
        // Agar "All" select ho, toh user ke scope (Branch/Restaurant) ka data dikhao
        if ($user->restaurant_id) {
            $query->where('restaurant_id', $user->restaurant_id);
        } else {
            $query->where('branch_id', $user->branch_id);
        }
    } else {
        // Unique Category ID ke base par fetch (Simple & Fast)
        $query->where('category_id', $category);
    }

    return response()->json($query->get());
}
// ২. ফাইনাল অর্ডার সাবমিট করা
public function placeOrder(Request $request)
{
    $request->validate([
        'table_id' => 'required|exists:tables,id',
        'items'    => 'required|array|min:1',
    ]);

    DB::beginTransaction();
    try {
        $user = auth()->user();
        $table = Table::findOrFail($request->table_id);

        // FIX: 'served' ko bhi yahan add kiya hai taake purana order repeat na ho
        $order = Order::where('table_id', $table->id)
                      ->whereNotIn('order_status', ['delivered', 'cancelled', 'served'])
                      ->first();

        $totalAmount = collect($request->items)->sum(fn($i) => $i['price'] * $i['qty']);

        if ($order) {
            // Agar pehle se "pending/ready" order hai toh usay update karein
            $order->update([
                'total_amount' => $totalAmount,
                'subtotal'     => $totalAmount,
                'order_status' => 'pending', // Items add hote hi status wapas pending (for kitchen)
            ]);
            $order->items()->delete();
        } else {
            // Agar table fresh book hui hai (purana order served ho chuka hai)
            $order = Order::create([
                'unique_order_id' => 'ORD-' . strtoupper(uniqid()),
                'restaurant_id'   => $user->restaurant_id,
                'branch_id'       => $user->branch_id,
                'table_id'        => $table->id,
                'waiter_id'       => $user->id,
                'order_type'      => 'dine_in',
                'payment_status'  => 'unpaid',
                'payment_method'  => 'cash',
                'order_status'    => 'pending', // Fresh Order
                'order_source'    => 'offline',
                'subtotal'        => $totalAmount,
                'total_amount'    => $totalAmount,
            ]);
        }

        // Save Items
        foreach ($request->items as $item) {
            $order->items()->create([
                'product_id'         => $item['id'],
                'item_name_snapshot' => $item['name'],
                'price_snapshot'     => $item['price'],
                'quantity'           => $item['qty'],
                'total_price'        => $item['price'] * $item['qty'],
            ]);
        }

        $table->update(['status' => 'occupied']);

        DB::commit();
        return response()->json(['status' => 'success', 'message' => 'Order updated/placed successfully!']);

    } catch (\Exception $e) {
        DB::rollback();
        return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
    }
}


public function getActiveOrder($tableId)
{
    // Wo order dhundo jo current table par hai aur abhi tak delivered/completed nahi hua
    $order = Order::with('items')
        ->where('table_id', $tableId)
        ->whereNotIn('order_status', ['delivered', 'cancelled'])
        ->latest()
        ->first();

    if (!$order) {
        return response()->json(['items' => []]);
    }

    // Items ko frontend cart format mein map karein
    $items = $order->items->map(function($item) {
        return [
            'id' => $item->product_id,
            'name' => $item->item_name_snapshot,
            'price' => $item->price_snapshot,
            'qty' => $item->quantity
        ];
    });

    return response()->json([
        'order_id' => $order->id,
        'items' => $items,
        'subtotal' => $order->subtotal
    ]);
}

public function getWaiterOrders()
{
    // Debugging ke liye: Pehle check karein total kitne orders hain is waiter ke
    $orders = Order::with(['table', 'items'])
        ->where('waiter_id', auth()->id())
        // Filhal statuses ko wide rakhein taake nazar aayein
        ->whereIn('order_status', ['pending', 'accepted', 'preparing', 'ready', 'served'])
        ->orderBy('created_at', 'desc')
        ->get();

    return response()->json($orders);
}
public function completeOrder(Request $request)
{
    $request->validate([
        'order_id' => 'required|exists:orders,id'
    ]);

    $order = Order::findOrFail($request->order_id);

    // Security check: Sirf wahi waiter update kare jisne order liya tha
    if ($order->waiter_id !== auth()->id()) {
        return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
    }

    DB::beginTransaction();
    try {
        // Status updates based on your requirement
        $order->update([
            'order_status'   => 'served',
            'payment_status' => 'paid'
        ]);

        // Table ko wapas available kar dena (Dine-in ke liye)
        if($order->table_id) {
            $order->table()->update(['status' => 'available']);
        }

        DB::commit();
        return response()->json(['status' => 'success', 'message' => 'Order served and payment recorded.']);
    } catch (\Exception $e) {
        DB::rollback();
        return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
    }
}
public function getWaiterProfile()
{
    $user = auth()->user(); // Logged-in waiter ka sara data
    
    // Sirf is waiter ke aaj ke orders count karne ke liye
    $todayOrders = Order::where('waiter_id', $user->id)
                        ->whereDate('created_at', today())
                        ->count();

    return response()->json([
        'name'   => $user->name,
        'email'  => $user->email,
        'branch' => $user->branch?->name ?? 'Main Branch',
        'phone'  => $user->phone ?? 'Not Provided',
        'joined' => $user->created_at->format('d M, Y'),
        'orders' => $todayOrders
    ]);
}
}
