<?php
namespace App\Repositories;

use App\Models\Contact;
use App\Interfaces\ContactRepositoryInterface;

class ContactRepository implements ContactRepositoryInterface
{

    public function all()
    {
        return Contact::with('user')->latest()->get();

    }

    public function create(array $data){

        return Contact::create($data);
        
    }

}
