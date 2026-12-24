<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Branch;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Support\BusinessDay;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class RevenueController extends Controller
{
    /** Dates chosen on the screen, or the last 30 days when none are chosen. */
    private function dates(Request $request): array
    {
        $request->validate(['from_date' => 'nullable|date', 'to_date' => 'nullable|date']);
        $to = $request->to_date ?: BusinessDay::today();
        $from = $request->from_date ?: ($request->to_date ? '2000-01-01' : Carbon::parse($to)->subDays(29)->toDateString());

        return [$from, $to];
    }

    private function filteredOrders(Request $request)
    {
        return Order::visibleTo($request->user())
            ->whereBetween('created_at', BusinessDay::range(...$this->dates($request)))
            ->when($request->branch_id, fn ($q, $id) => $q->where('branch_id', $id))
            ->when($request->area_id, fn ($q, $id) => $q->where('area_id', $id));
    }

    private function stats($orders): array
    {
        $sales = $orders->whereIn('order_status', Order::FINISHED);
        $cancelled = $orders->where('order_status', 'cancelled');

        return [
            'total_revenue' => $sales->sum('total_amount'),
            'sales_count' => $sales->count(),
            'aov' => $sales->avg('total_amount') ?? 0,
            'order_count' => $orders->count(),
            'open_count' => $orders->count() - $sales->count() - $cancelled->count(),
            'cancelled_count' => $cancelled->count(),
            'cancelled_amount' => $cancelled->sum('total_amount'),
            'refunded_amount' => $cancelled->where('payment_status', 'refunded')->sum('total_amount'),
            // Every sale is in exactly one of these, so they always add up to the revenue.
            'unpaid_amount' => $sales->where('payment_status', 'unpaid')->sum('total_amount'),
            'by_method' => $sales->where('payment_status', '!=', 'unpaid')
                ->groupBy(fn ($order) => Order::METHOD_LABELS[$order->payment_method])
                ->map(fn ($group) => $group->sum('total_amount'))->sortDesc(),
        ];
    }

    public function index(Request $request)
    {
        $orders = $this->filteredOrders($request)->with(['branch', 'area'])->latest()->get();
        $todaySale = Order::visibleTo($request->user())->completed()
            ->whereBetween('created_at', BusinessDay::range(BusinessDay::today()))->sum('total_amount');

        return view('restourent.branch.revenue', [
            'stats' => $this->stats($orders) + ['today_sale' => $todaySale],
            'orders' => $orders,
            'dates' => $this->dates($request),
            'branches' => $this->branchChoices(),
            'allAreas' => $this->areas($request),
        ]);
    }

    public function downloadPDF(Request $request)
    {
        $orders = $this->filteredOrders($request)->with('branch')->latest()->get();

        return Pdf::loadView('restourent.branch.revenue_pdf', [
            'orders' => $orders,
            'stats' => $this->stats($orders),
            'dates' => $this->dates($request),
            'branch' => Branch::find($request->user()->branch_id ?? $request->branch_id)?->name ?? 'All branches',
            'area' => $request->area_id ? Area::find($request->area_id)?->name : 'All areas',
        ])->download('Revenue_Report.pdf');
    }

    public function advancedReporting(Request $request)
    {
        if (! $request->ajax()) {
            return view('restourent.branch.advanced_reporting', [
                'areas' => $this->areas($request),
                'categories' => Category::when($request->user()->restaurant_id, fn ($q, $id) => $q->where('restaurant_id', $id))->get(),
            ]);
        }

        $query = $this->filteredOrders($request)
            ->when($request->category_id, fn ($q, $id) => $q->whereHas(
                'items', fn ($items) => $items->whereIn('product_id', fn ($p) => $p->select('id')->from('products')->where('category_id', $id))
            ));
        $sales = (clone $query)->completed();
        $soldItems = fn () => OrderItem::whereIn('order_id', (clone $sales)->select('id'));

        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('total_amount', fn ($row) => 'RS '.number_format($row->total_amount, 2))
            ->editColumn('order_status', function ($row) {
                $class = match ($row->order_status) {
                    'delivered', 'served' => 'success', 'cancelled' => 'danger', default => 'warning',
                };

                return '<span class="badge badge-'.$class.'">'.ucfirst($row->order_status).'</span>';
            })
            ->rawColumns(['order_status'])
            ->with([
                'sumTotal' => number_format((clone $sales)->sum('total_amount'), 2),
                'totalOrders' => (clone $query)->count(),
                'pendingOrders' => (clone $query)->where('order_status', 'pending')->count(),
                'topProducts' => $soldItems()
                    ->selectRaw('item_name_snapshot as label, SUM(quantity) as qty, SUM(total_price) as total')
                    ->groupBy('item_name_snapshot')->orderByDesc('qty')->limit(5)->get(),
                'catRevenue' => $soldItems()
                    ->join('products', 'order_items.product_id', '=', 'products.id')
                    ->join('categories', 'products.category_id', '=', 'categories.id')
                    ->selectRaw('categories.name as label, SUM(order_items.total_price) as total')
                    ->groupBy('categories.name')->get(),
            ])
            ->make(true);
    }

    public function branchAreaReporting(Request $request)
    {
        $orders = $request->area_id
            ? $this->filteredOrders($request)->completed()->latest()->get()
            : collect();

        return view('restourent.area_reporting', [
            'branches' => $this->branchChoices(),
            'allAreas' => $this->areas($request),
            'orders' => $orders,
            'dates' => $this->dates($request),
            'stats' => ['total_sale' => $orders->sum('total_amount'), 'order_count' => $orders->count()],
        ]);
    }

    private function areas(Request $request)
    {
        return Area::when($request->user()->restaurant_id, fn ($q, $id) => $q->where('restaurant_id', $id))
            ->orderBy('name')->get(['id', 'name']);
    }
}
