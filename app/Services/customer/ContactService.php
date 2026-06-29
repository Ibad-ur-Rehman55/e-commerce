<?php

namespace App\Services\customer;

use Exception;
use App\Models\Contact;
use App\Exceptions\DuplicateContactException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Interfaces\ContactRepositoryInterface;

class ContactService
{
    protected ContactRepositoryInterface $contactRepository;

    public function __construct(ContactRepositoryInterface $contactRepository)
    {
        $this->contactRepository = $contactRepository;
    }

    public function create(array $data): array
    {
        DB::beginTransaction();

        try {

            if (Auth::check()) {
                $data['user_id'] = Auth::id();
            }

            $data['name'] = trim($data['name']);
            $data['status'] = 'pending';

            $existing = Contact::where('email', $data['email'])
                ->where('subject', $data['subject'])
                ->whereDate('created_at', today())
                ->first();

            if ($existing) {
                throw new DuplicateContactException(
                    'You have already submitted this message today.'
                );
            }

$data['ticket_no'] = 'TKT-' . strtoupper(uniqid());

            $contact = $this->contactRepository->create($data);

            DB::commit();

            return [
                'success' => true,
                'message' => 'Message submitted successfully.',
                'data' => $contact,
            ];

        } catch (Exception $e) {

            DB::rollBack();

            Log::error('Contact Create Error', [
                'message' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public function getAllContacts()
    {
        return Contact::query()->latest();
    }
}
