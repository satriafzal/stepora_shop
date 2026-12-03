<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreSetting extends Model
{
    protected $fillable = [
        'store_name',
        'warehouse_city',
        'warehouse_address',
        'support_email',
        'support_phone',
    ];
}
