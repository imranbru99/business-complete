<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessCompleteCrew extends Model
{
    protected $table = 'b0986_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hourly_rate', 'hours_week', 'review_on', 'overtime_ok'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'review_on' => 'date', 'overtime_ok' => 'boolean'];
}
