<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportMarketingSupply extends Model
{
    protected $table = 'b0490_supply';

    protected $fillable = ['supplier_name', 'item_name', 'next_delivery', 'contact_name', 'contract_until', 'currency_code'];

    protected $casts = ['next_delivery' => 'date', 'contract_until' => 'date'];
}
