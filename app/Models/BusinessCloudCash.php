<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessCloudCash extends Model
{
    protected $table = 'b0977_cash';

    protected $fillable = ['money_title', 'payer_name', 'paid_amount', 'money_state', 'late_fee', 'money_note'];

    protected $casts = ['paid_amount' => 'decimal:2', 'late_fee' => 'decimal:2'];
}
