<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Customer\ContactService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Yajra\DataTables\Facades\DataTables;

class AdminContactController extends Controller
{
    public function __construct(
        protected ContactService $contactService
    ) {}

    public function index()
    {
        return Inertia::render('admin/contacts/Index');
    }

    public function data(Request $request)
    {
        $contacts = $this->contactService->getAllContacts();

        return DataTables::of($contacts)
            ->addIndexColumn()
            ->editColumn('created_at', function ($row) {
                return $row->created_at->format('d M Y h:i A');
            })
            ->addColumn('action', function ($row) {
                return '<button>View</button>';
            })
            ->addColumn('total', function ($row) {
                dd($row);
            })
            ->rawColumns(['action'])
            ->make(true);
    }
}
