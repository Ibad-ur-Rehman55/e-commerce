<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\admin\OrderService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Yajra\DataTables\Facades\DataTables;

class OrderController extends Controller
{
    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function index()
    {
        return Inertia::render('admin/Orders/Index');
    }

    public function data(Request $request)
    {
        $orders = $this->orderService->getAllOrders();

        return DataTables::of($orders)
            ->addIndexColumn()

            ->addColumn('customer_name', function ($row) {
                return optional($row->user)->name ?? '-';
            })

            ->addColumn('email', function ($row) {
                return optional($row->user)->email ?? '-';
            })

            ->addColumn('phone', function ($row) {
                return optional($row->user)->phone ?? '-';
            })

            ->addColumn('total_amount', function ($row) {
                return $row->total;
            })

            ->addColumn('status_badge', function ($row) {

                if ($row->status === 'pending') {
                    return '<span class="badge bg-warning">Pending</span>';
                }

                if ($row->status === 'paid') {
                    return '<span class="badge bg-success">Paid</span>';
                }

                if ($row->status === 'completed') {
                    return '<span class="badge bg-primary">Completed</span>';
                }

                return '<span class="badge bg-danger">Cancelled</span>';
            })

            ->addColumn('action', function ($row) {
                return '
                    <a href="/admin/orders/' . $row->id . '" class="btn btn-sm btn-info">
                        View
                    </a>
                ';
            })

            ->rawColumns(['status_badge', 'action'])
            ->make(true);
    }
}
