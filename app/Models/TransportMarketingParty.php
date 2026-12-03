<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportMarketingParty extends Model
{
    protected $table = 'b0490_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'priority_band', 'money_amount', 'handler_name'];

    protected $casts = ['credit_ok' => 'boolean', 'money_amount' => 'decimal:2'];
}
