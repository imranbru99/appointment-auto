<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentAutoDiary extends Model
{
    protected $table = 'b0735_diary';

    protected $fillable = ['owner_name', 'location_name', 'severity', 'minutes_spent', 'cost_impact', 'happened_at'];

    protected $casts = ['cost_impact' => 'decimal:2', 'happened_at' => 'datetime'];
}
