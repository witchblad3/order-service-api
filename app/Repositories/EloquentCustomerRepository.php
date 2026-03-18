<?php

namespace App\Repositories;

use App\Models\Customer;
use App\Repositories\Contracts\CustomerRepositoryInterface;

class EloquentCustomerRepository implements CustomerRepositoryInterface
{
    public function findOrFail(int $customerId): Customer
    {
        return Customer::query()->findOrFail($customerId);
    }
}
