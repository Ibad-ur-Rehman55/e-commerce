<?php
namespace App\Services\admin;


use App\Interfaces\UserRepositoryInterface;


class UserService
{
    protected $userRepo;

    public function __construct(UserRepositoryInterface $userRepo)
    {
        $this->userRepo = $userRepo;
    }

    public function getUsers(?string $search = null)
    {
        return $this->userRepo->getAll($search);
    }
}
