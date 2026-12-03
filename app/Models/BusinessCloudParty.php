<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessCloudParty extends Model
{
    protected $table = 'b0977_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'quantity_count', 'window_end', 'renewal_on'];

    protected $casts = ['window_end' => 'datetime', 'renewal_on' => 'date'];
}
