<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessCloudDiary extends Model
{
    protected $table = 'b0977_diary';

    protected $fillable = ['entry_title', 'happened_at', 'location_name', 'follow_up_on', 'entry_body', 'witness_name'];

    protected $casts = ['happened_at' => 'datetime', 'follow_up_on' => 'date'];
}
