<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentAutoParty extends Model
{
    protected $table = 'b0735_party';

    protected $fillable = ['account_name', 'contact_name', 'due_on', 'priority_band', 'money_amount', 'handler_name'];

    protected $casts = ['due_on' => 'date', 'money_amount' => 'decimal:2'];
}
