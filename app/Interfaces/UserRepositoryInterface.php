<?php

namespace App\Interfaces;

interface UserRepositoryInterface
{
    public function getAll(?string $search = null);
}
