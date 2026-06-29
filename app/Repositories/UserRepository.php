<?php
namespace App\Repositories;
use App\Interfaces\UserRepositoryInterface;

use App\Models\User;

class UserRepository implements UserRepositoryInterface
{
    public function getAll(?string $search = null)
    {
        $query = User::query();

        if ($search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
        }

        return $query->get();
    }
}
