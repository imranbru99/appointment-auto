<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentAutoRecord extends Model
{
    protected $table = 'b0735_record';

    protected $fillable = ['visit_title', 'booked_for', 'visit_fee', 'odometer_km', 'due_on', 'quantity_count'];

    protected $casts = ['booked_for' => 'datetime', 'visit_fee' => 'decimal:2', 'due_on' => 'date'];
}
