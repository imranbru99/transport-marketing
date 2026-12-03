<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportMarketingDiary extends Model
{
    protected $table = 'b0490_diary';

    protected $fillable = ['entry_title', 'happened_on', 'severity', 'minutes_spent', 'public_flag', 'diary_note'];

    protected $casts = ['happened_on' => 'date', 'public_flag' => 'boolean'];
}
