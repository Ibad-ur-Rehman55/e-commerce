<?php

namespace App\Repositories;

use App\Interfaces\OrderRepositoryInterface;
use App\Models\Order;

class OrderRepository implements OrderRepositoryInterface
{
    public function getAll()
    {
        return Order::with('user')->latest()->get();
    }

    public function contactCreate(){}
}
