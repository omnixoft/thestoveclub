<?php

namespace App\Http\Controllers;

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
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;
use Barryvdh\DomPDF\Facade\Pdf; // dompdf install hona chahiye

class RevenueController extends Controller
{
    private function revenueOrdersQuery(Request $request)
    {
        $user = auth()->user();
        $query = Order::query();
        $tz = 'Asia/Karachi';

        if ($user->hasRole('Restaurant') && $user->restaurant_id) {
            $branchIds = Branch::where('restaurant_id', $user->restaurant_id)->pluck('id');
            $query->where(function ($q) use ($user, $branchIds) {
                $q->where('restaurant_id', $user->restaurant_id)
                  ->orWhereIn('branch_id', $branchIds);
            });

            if ($request->filled('branch_id')) {
                $query->where('branch_id', $request->branch_id);
            }
        } elseif ($user->branch_id) {
            $query->where('branch_id', $user->branch_id);
        } else {
            $query->whereRaw('1 = 0');
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                Carbon::parse($request->start_date, $tz)->startOfDay(),
                Carbon::parse($request->end_date, $tz)->endOfDay(),
            ]);
        } elseif ($request->filled('start_date')) {
            $query->where('created_at', '>=', Carbon::parse($request->start_date, $tz)->startOfDay());
        } elseif ($request->filled('end_date')) {
            $query->where('created_at', '<=', Carbon::parse($request->end_date, $tz)->endOfDay());
        } else {
            $query->whereBetween('created_at', [
                Carbon::now($tz)->subDays(30)->startOfDay(),
                Carbon::now($tz)->endOfDay(),
            ]);
        }

        return $query;
    }


public function index(Request $request)
{
    $query = $this->revenueOrdersQuery($request)->with(['branch', 'area']);
    if ($request->filled('area_id')) {
        $query->where('area_id', $request->area_id);
    }
    if ($request->filled('from_date')) {
        $query->whereDate('created_at', '>=', $request->from_date);
    }
    if ($request->filled('to_date')) {
        $query->whereDate('created_at', '<=', $request->to_date);
    }

    if ($request->ajax()) {
        return DataTables::of((clone $query)->latest())
            ->addIndexColumn()
            ->editColumn('id', fn ($row) => $row->unique_order_id ?? ('#' . $row->id))
            ->editColumn('payment_method', function ($row) {
                return '<span class="badge badge-info">'.strtoupper($row->payment_method).'</span>';
            })
            ->editColumn('order_status', function ($row) {
                $class = match ($row->order_status) {
                    'delivered' => 'success',
                    'cancelled' => 'danger',
                    default => 'warning'
                };
                return '<span class="badge badge-'.$class.'">'.ucfirst($row->order_status).'</span>';
            })
            ->editColumn('total_amount', function ($row) {
                return 'RS ' . number_format($row->total_amount, 2);
            })
            ->editColumn('created_at', function ($row) {
                return $row->created_at
                    ? Carbon::parse($row->created_at)->timezone('Asia/Karachi')->format('d-M-Y h:i A')
                    : '-';
            })
            ->rawColumns(['payment_method', 'order_status'])
            ->make(true);
    }

    $all_orders = (clone $query)->latest()->get();
    $delivered_orders = $all_orders->where('order_status', 'delivered');
    $cancelled_orders = $all_orders->where('order_status', 'cancelled');
    $tz = 'Asia/Karachi';
    $deliveredCount = $delivered_orders->count();
    $totalRev = $delivered_orders->sum('total_amount');

    $stats = [
        'total_revenue'   => $totalRev,
        'today_sale'      => $delivered_orders->filter(function ($order) use ($tz) {
            $created = Carbon::parse($order->created_at)->timezone($tz);
            return $created->isSameDay(Carbon::now($tz));
        })->sum('total_amount'),
        'order_count'     => $all_orders->count(),
        'pending_count'   => $all_orders->where('order_status', 'pending')->count(),
        'cancelled_count' => $cancelled_orders->count(),
        'loss_amount'     => $cancelled_orders->sum('total_amount'),
        'aov'             => $deliveredCount > 0 ? ($totalRev / $deliveredCount) : 0,
        'net_profit'      => $totalRev * 0.40,
        'online_revenue'  => $delivered_orders->where('payment_method', 'online')->sum('total_amount'),
        'cod_revenue'     => $delivered_orders->whereIn('payment_method', ['cod', 'Cash'])->sum('total_amount'),
    ];

    $resId = auth()->user()->restaurant_id;
    $branches = Branch::where('restaurant_id', $resId)->get(['id', 'name']);
    $allAreas = \App\Models\Area::where('restaurant_id', $resId)->orderBy('name')->get(['id', 'name']);
    $orders = $all_orders;

    return view('restourent.branch.revenue', compact('stats', 'orders', 'branches', 'allAreas'));
}

public function getRevenueData(Request $request)
{
    $query = $this->revenueOrdersQuery($request)->latest();
    if ($request->filled('from_date')) {
        $query->whereDate('created_at', '>=', $request->from_date);
    }
    if ($request->filled('to_date')) {
        $query->whereDate('created_at', '<=', $request->to_date);
    }
    $orders = $query->limit(100)->get()->map(function ($row) {
        return [
            'id' => $row->id,
            'unique_order_id' => $row->unique_order_id,
            'order_type' => ucfirst(str_replace('_', ' ', $row->order_type)),
            'payment_method' => strtoupper($row->payment_method),
            'order_status' => ucfirst($row->order_status),
            'total_amount' => 'Rs. ' . number_format((float) $row->total_amount),
            'created_at' => $row->created_at ? Carbon::parse($row->created_at)->timezone('Asia/Karachi')->format('d M Y, h:i A') : '-',
        ];
    });
    return response()->json(['data' => $orders]);
}

// PDF Download Function
public function downloadPDF(Request $request) {
    $orders = $this->revenueOrdersQuery($request)->latest()->get();

    $pdf = Pdf::loadView('restourent.branch.revenue_pdf', compact('orders'));
    return $pdf->download('Revenue_Report.pdf');
}
// public function revenueReport(Request $request)
// {
//     if ($request->ajax()) {
//         $branch_id = auth()->user()->branch_id;
        
//         // Base query: Sab orders fetch karein (sirf branch check karein)
//         $query = Order::where('branch_id', $branch_id);

//         // 1. Order Type Filter (Delivery/Takeaway)
//         if ($request->filled('order_type')) {
//             $query->where('order_type', $request->order_type);
//         }

//         // 2. Order Status Filter (Naya Logic: Pending, Cancelled, Delivered etc.)
//         if ($request->filled('order_status')) {
//             $query->where('order_status', $request->order_status);
//         } else {
//             // Default: Agar koi status select na ho, to cancelled orders ko report se bahar rakhna hai to ye line rakhein
//             // $query->where('order_status', '!=', 'cancelled');
//         }

//         // 3. Date Filter
//         if ($request->filled('start_date') && $request->filled('end_date')) {
//             $query->whereBetween('created_at', [
//                 Carbon::parse($request->start_date)->startOfDay(),
//                 Carbon::parse($request->end_date)->endOfDay()
//             ]);
//         } else {
//             $query->whereDate('created_at', Carbon::today());
//         }

//         $totalSum = $query->sum('total_amount');

//         return DataTables::of($query)
//             ->addIndexColumn()
//             ->editColumn('total_amount', fn($row) => 'RS ' . number_format($row->total_amount, 2))
//             ->editColumn('order_status', function($row) {
//                 // Status ke hisab se badge color
//                 $statusClasses = [
//                     'pending' => 'light', 'accepted' => 'primary', 'preparing' => 'info',
//                     'ready' => 'secondary', 'dispatched' => 'warning', 'delivered' => 'success', 'cancelled' => 'danger'
//                 ];
//                 $class = $statusClasses[$row->order_status] ?? 'dark';
//                 return '<span class="badge badge-'.$class.'">'.ucfirst($row->order_status).'</span>';
//             })
//             ->editColumn('order_type', function($row) {
//                 $class = $row->order_type == 'delivery' ? 'outline-primary' : 'outline-warning';
//                 return '<span class="badge badge-'.$class.'">'.ucfirst($row->order_type).'</span>';
//             })
//             ->rawColumns(['order_type', 'order_status'])
//             ->with(['sumTotal' => number_format($totalSum, 2)])
//             ->make(true);
//     }

//     return view('restourent.branch.revenue_report');
// }



public function revenueReport(Request $request)
{
    if ($request->ajax()) {
        $user = auth()->user();
        $query = Order::query();

        if ($user->hasRole('Restaurant') && $user->restaurant_id) {
            $branchIds = Branch::where('restaurant_id', $user->restaurant_id)->pluck('id');
            $query->where(function ($q) use ($user, $branchIds) {
                $q->where('restaurant_id', $user->restaurant_id)
                  ->orWhereIn('branch_id', $branchIds);
            });
            if ($request->filled('branch_id')) {
                $query->where('branch_id', $request->branch_id);
            }
        } elseif ($user->branch_id) {
            $query->where('branch_id', $user->branch_id);
        } else {
            $query->whereRaw('1 = 0');
        }

        // 1. Order Type Filter (Point #9: Order Source logic)
        if ($request->filled('order_type')) {
            $query->where('order_type', $request->order_type);
        }

        // 2. Order Status Filter (Point #7: Order Statuses)
        if ($request->filled('order_status')) {
            $query->where('order_status', $request->order_status);
        }

        // 3. Date Filter
        $tz = 'Asia/Karachi';
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                Carbon::parse($request->start_date, $tz)->startOfDay(),
                Carbon::parse($request->end_date, $tz)->endOfDay()
            ]);
        } elseif ($request->filled('start_date')) {
            $query->where('created_at', '>=', Carbon::parse($request->start_date, $tz)->startOfDay());
        } elseif ($request->filled('end_date')) {
            $query->where('created_at', '<=', Carbon::parse($request->end_date, $tz)->endOfDay());
        } else {
            $query->whereBetween('created_at', [
                Carbon::now($tz)->subDays(30)->startOfDay(),
                Carbon::now($tz)->endOfDay()
            ]);
        }

        // --- Metrics Calculation Start (Jo filters ke baad accurate data dega) ---
        
        // Point #3: Total Sales
        $totalSum = $query->sum('total_amount');
        
        // Point #4: Total Orders
        $totalOrders = $query->count();
        
        // Point #5: Average Order Value (AOV)
        $aov = ($totalOrders > 0) ? ($totalSum / $totalOrders) : 0;

        // --- Metrics Calculation End ---

        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('total_amount', fn($row) => 'RS ' . number_format($row->total_amount, 2))
            ->editColumn('order_status', function($row) {
                $statusClasses = [
                    'pending' => 'light', 'accepted' => 'primary', 'preparing' => 'info',
                    'ready' => 'secondary', 'dispatched' => 'warning', 'delivered' => 'success', 'cancelled' => 'danger'
                ];
                $class = $statusClasses[$row->order_status] ?? 'dark';
                return '<span class="badge badge-'.$class.'">'.ucfirst($row->order_status).'</span>';
            })
            ->editColumn('order_type', function($row) {
                $class = $row->order_type == 'delivery' ? 'outline-primary' : 'outline-warning';
                return '<span class="badge badge-'.$class.'">'.ucfirst($row->order_type).'</span>';
            })
            ->rawColumns(['order_type', 'order_status'])
            // Saara metrics data frontend ko 'with' ke zariye bhej rahe hain
            ->with([
                'sumTotal'   => number_format($totalSum, 2),
                'totalOrders' => $totalOrders,
                'avgOrderValue' => number_format($aov, 2)
            ])
            ->make(true);
    }

    return view('restourent.branch.revenue_report');
}

public function advancedReporting(Request $request)
{
    $user = auth()->user();
    $branch_id = $user->branch_id;
    $restaurant_id = $user->restaurant_id;

    if ($request->ajax()) {
        try {
            // Base Query
            $query = Order::where('branch_id', $branch_id);

            // Filters (Area, Category, Date) - Same as before
            if ($request->filled('area_id')) {
                $areaId = $request->area_id;
                $query->whereHas('branch', function($q) use ($areaId) {
                    $q->whereJsonContains('area_id', $areaId);
                });
            }
            if ($request->filled('category_id')) {
                $query->whereHas('items.product', function($q) use ($request) {
                    $q->where('category_id', $request->category_id);
                });
            }
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $query->whereBetween('created_at', [
                    \Carbon\Carbon::parse($request->start_date)->startOfDay(),
                    \Carbon\Carbon::parse($request->end_date)->endOfDay()
                ]);
            }

            $clonedQuery = clone $query;
            $orderIds = $clonedQuery->pluck('id');

            // 🔥 1. REVENUE: Sirf 'delivered' orders ka total
            $sumTotal = Order::whereIn('id', $orderIds)
                ->where('order_status', 'delivered')
                ->sum('total_amount');

            // 🔥 2. PENDING: Sirf 'pending' orders ka count
            $pendingOrders = Order::whereIn('id', $orderIds)
                ->where('order_status', 'pending')
                ->count();

            $totalOrders = $clonedQuery->count();

            // TOP 5 SELLING PRODUCTS
            $topProducts = \App\Models\OrderItem::whereIn('order_id', $orderIds)
                ->selectRaw('item_name_snapshot as label, SUM(quantity) as qty, SUM(total_price) as total')
                ->groupBy('item_name_snapshot')
                ->orderBy('qty', 'desc')
                ->limit(5)->get();

            // CATEGORY WISE REVENUE (Sirf Delivered Orders ke items)
            $deliveredOrderIds = Order::whereIn('id', $orderIds)->where('order_status', 'delivered')->pluck('id');
            $catRevenue = \App\Models\OrderItem::whereIn('order_id', $deliveredOrderIds)
                ->join('products', 'order_items.product_id', '=', 'products.id')
                ->join('categories', 'products.category_id', '=', 'categories.id')
                ->selectRaw('categories.name as label, SUM(order_items.total_price) as total')
                ->groupBy('categories.name')->get();

            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('total_amount', fn($row) => 'RS ' . number_format($row->total_amount, 2))
                ->editColumn('order_status', function($row) {
                    $class = ($row->order_status == 'delivered') ? 'success' : (($row->order_status == 'pending') ? 'warning' : 'danger');
                    return '<span class="badge badge-'.$class.'">'.ucfirst($row->order_status).'</span>';
                })
                ->rawColumns(['order_status'])
                ->with([
                    'sumTotal' => number_format($sumTotal, 2),
                    'totalOrders' => $totalOrders,
                    'pendingOrders' => $pendingOrders,
                    'topProducts' => $topProducts,
                    'catRevenue' => $catRevenue
                ])
                ->make(true);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    $areas = \DB::table('areas')->where('restaurant_id', $restaurant_id)->get();
    $categories = \App\Models\Category::where('restaurant_id', $restaurant_id)->get();
    
    return view('restourent.branch.advanced_reporting', compact('areas', 'categories'));
}

public function restaurantAdminReporting(Request $request)
{
    $restaurant_id = auth()->user()->restaurant_id;
    $branch_id = $request->branch_id;
    $tz = 'Asia/Karachi';

    $branches = Branch::where('restaurant_id', $restaurant_id)->get();
    $branchIds = $branches->pluck('id');

    $query = Order::with(['items.product', 'branch'])
        ->where(function ($q) use ($restaurant_id, $branchIds) {
            $q->where('restaurant_id', $restaurant_id)
              ->orWhereIn('branch_id', $branchIds);
        });

    if ($request->filled('branch_id')) {
        $query->where('branch_id', $branch_id);
    }

    if ($request->filled('area_id')) {
        $query->where('area_id', $request->area_id);
    }

    if ($request->filled('customer_phone')) {
        $phone = preg_replace('/\D+/', '', $request->customer_phone);
        $query->where(function ($q) use ($request, $phone) {
            $q->where('delivery_phone', 'LIKE', '%' . $request->customer_phone . '%');
            if ($phone !== '') {
                $q->orWhere('delivery_phone', 'LIKE', '%' . $phone . '%');
            }
        });
    }

    if ($request->filled('category_id')) {
        $productIds = \App\Models\Product::where('restaurant_id', $restaurant_id)
            ->where('category_id', $request->category_id)
            ->pluck('id');
        $query->whereHas('items', function ($q) use ($request, $productIds) {
            if ($request->filled('product_id')) {
                $q->where('product_id', $request->product_id);
            } else {
                $q->whereIn('product_id', $productIds);
            }
        });
    } elseif ($request->filled('product_id')) {
        $query->whereHas('items', function ($q) use ($request) {
            $q->where('product_id', $request->product_id);
        });
    }

    $hasDateFilter = $request->filled('from_date') || $request->filled('to_date');
    if ($request->filled('customer_phone') && !$hasDateFilter) {
        $fromDate = Carbon::now($tz)->subYear()->toDateString();
        $toDate = Carbon::now($tz)->toDateString();
    } else {
        $fromDate = $request->from_date ?? Carbon::now($tz)->subDays(30)->toDateString();
        $toDate = $request->to_date ?? Carbon::now($tz)->toDateString();
    }

    $query->whereBetween('created_at', [
        Carbon::parse($fromDate, $tz)->startOfDay(),
        Carbon::parse($toDate, $tz)->endOfDay(),
    ]);

    $orders = $query->latest()->get();

    $deliveredOrders = $orders->where('order_status', 'delivered');
    $stats = [
        'total_sale' => $deliveredOrders->sum('total_amount'),
        'order_count' => $orders->count(),
        'pending' => $orders->where('order_status', 'pending')->count(),
        'cancelled' => $orders->where('order_status', 'cancelled')->count(),
        'aov' => $deliveredOrders->count() > 0
            ? ($deliveredOrders->sum('total_amount') / $deliveredOrders->count())
            : 0,
    ];

    $allAreas = \DB::table('areas')->where('restaurant_id', $restaurant_id)->get();
    $categories = \App\Models\Category::where('restaurant_id', $restaurant_id)->get();
    $products = \App\Models\Product::where('restaurant_id', $restaurant_id)->get();

    return view("restourent.reporting", compact('orders', 'stats', 'branches', 'allAreas', 'categories', 'products'));
}

public function branchAreaReporting(Request $request)
{
    $restaurant_id = auth()->user()->restaurant_id;
    $branches = Branch::where('restaurant_id', $restaurant_id)->get();
    
    // Dependent Dropdown ke liye data
    $allAreas = \DB::table('areas')->where('restaurant_id', $restaurant_id)->get();

    $orders = collect();
    $stats = ['total_sale' => 0, 'order_count' => 0];

    if ($request->filled('branch_id') && $request->filled('area_id')) {
        $fromDate = $request->from_date ?? date('Y-m-d');
        $toDate = $request->to_date ?? date('Y-m-d');

        // Direct Area ID se filter (Fast Query)
        $query = Order::where('restaurant_id', $restaurant_id)
                      ->where('branch_id', $request->branch_id)
                      ->where('area_id', $request->area_id) // <--- Direct Match
                      ->where('order_status', 'delivered')
                      ->whereBetween('created_at', [$fromDate . ' 00:00:00', $toDate . ' 23:59:59']);

        $orders = $query->latest()->get();
        $stats['total_sale'] = $orders->sum('total_amount');
        $stats['order_count'] = $orders->count();
    }

    return view("restourent.area_reporting", compact('branches', 'allAreas', 'orders', 'stats'));
}
// 2. Data fetch karega (AJAX)
public function getOrderData(Request $request, $type)
{
    $branch_id = auth()->user()->branch_id;
    
    $query = Order::where('restaurant_id', $branch_id)
                  ->where('order_type', $type)
                  ->where('payment_status', 'paid');

    // Date Filter Logic
    if ($request->filled('start_date') && $request->filled('end_date')) {
        $query->whereBetween('created_at', [
            Carbon::parse($request->start_date)->startOfDay(),
            Carbon::parse($request->end_date)->endOfDay()
        ]);
    } else {
        // Default: Aaj ka data
        $query->whereDate('created_at', Carbon::today());
    }

    $totalSum = $query->sum('total_amount');

    return DataTables::of($query)
        ->addIndexColumn()
        ->editColumn('total_amount', fn($row) => 'RS ' . number_format($row->total_amount, 2))
        ->editColumn('created_at', fn($row) => $row->created_at->format('d-m-Y h:i A'))
        ->with([
            'sumTotal' => number_format($totalSum, 2)
        ])
        ->make(true);
}
public function takeawayOrders(Request $request)
{
    $branch_id = auth()->user()->branch_id;
    
    $query = Order::where('restaurant_id', $branch_id)
                  ->where('order_type', 'takeaway'); // Sirf Takeaway filter

    // Date Search Logic
    if ($request->filled('start_date')) {
        $query->whereDate('created_at', '>=', $request->start_date);
    }
    if ($request->filled('end_date')) {
        $query->whereDate('created_at', '<=', $request->end_date);
    }

    $orders = $query->latest()->get();

    // Stats sirf takeaway ke liye
    $total_revenue = $orders->sum('total_amount');
    $total_orders = $orders->count();

    return view('restourent.branch.takeaway_orders', compact('orders', 'total_revenue', 'total_orders'));
}

}
