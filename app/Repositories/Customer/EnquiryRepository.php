<?php

namespace App\Repositories\Customer;

use Illuminate\Support\Facades\DB;

class EnquiryRepository
{
    public function create(array $attributes): void
    {
        DB::table('customer_enquiries')->insert($attributes);
    }
}
