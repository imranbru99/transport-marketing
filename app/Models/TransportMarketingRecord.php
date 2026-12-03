<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportMarketingRecord extends Model
{
    protected $table = 'b0490_record';

    protected $fillable = ['unit_code', 'plate_no', 'delivered', 'due_on', 'channel_name', 'sequence_no'];

    protected $casts = ['delivered' => 'boolean', 'due_on' => 'date'];
}
