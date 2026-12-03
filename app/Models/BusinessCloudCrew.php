<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessCloudCrew extends Model
{
    protected $table = 'b0977_crew';

    protected $fillable = ['crew_name', 'role_title', 'skill_name', 'review_on', 'overtime_ok', 'language_name'];

    protected $casts = ['review_on' => 'date', 'overtime_ok' => 'boolean'];
}
