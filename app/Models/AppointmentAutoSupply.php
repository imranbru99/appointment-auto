<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentAutoSupply extends Model
{
    protected $table = 'b0735_supply';

    protected $fillable = ['item_name', 'min_order', 'quality_ok', 'warehouse_name', 'supply_note', 'tax_number'];

    protected $casts = ['quality_ok' => 'boolean'];
}
