<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Services\admin\UserService;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function index(Request $request)
    {


        return Inertia::render('admin/user/Index');
    }

    public function data(Request $request){

        $user = $this->userService->getUsers();


        return DataTables::of($user)
        ->addIndexColumn()
        ->addColumn('action', function ($user) {
            return '
                <button class="btn btn-sm btn-primary edit" data-id="'.$user->id.'">Edit</button>
                <button class="btn btn-sm btn-danger delete" data-id="'.$user->id.'">Delete</button>
            ';
        })
        ->rawColumns(['action'])
        ->make(true);


    }
}
