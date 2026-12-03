<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentAutoCash extends Model
{
    protected $table = 'b0735_cash';

    protected $fillable = ['payer_name', 'tax_amount', 'reference_code', 'receipt_sent', 'late_fee', 'money_note'];

    protected $casts = ['tax_amount' => 'decimal:2', 'receipt_sent' => 'boolean', 'late_fee' => 'decimal:2'];
}
