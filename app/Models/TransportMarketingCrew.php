<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportMarketingCrew extends Model
{
    protected $table = 'b0490_crew';

    protected $fillable = ['crew_name', 'role_title', 'hired_on', 'hours_week', 'overtime_ok', 'crew_note'];

    protected $casts = ['hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
