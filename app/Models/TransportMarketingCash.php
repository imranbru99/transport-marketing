<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportMarketingCash extends Model
{
    protected $table = 'b0490_cash';

    protected $fillable = ['money_title', 'payer_name', 'net_amount', 'paid_amount', 'reference_code', 'receipt_sent'];

    protected $casts = ['net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'receipt_sent' => 'boolean'];
}
