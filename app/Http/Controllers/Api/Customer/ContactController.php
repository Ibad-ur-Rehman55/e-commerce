<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\customer\ContactService;
use Inertia\Inertia;

class ContactController extends Controller
{
    protected ContactService $contactService;

    public function __construct(ContactService $contactService)
    {
        $this->contactService = $contactService;
    }


public function index()
{
    return Inertia::render('customer/contact/Contact');
}



    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $result = $this->contactService->create(
            $request->all()
        );

        if (!$result['success']) {
            return back()->withErrors([
                'contact' => $result['message']
            ]);
        }

        return redirect()
            ->back()
            ->with('success', $result['message']);
    }
}
