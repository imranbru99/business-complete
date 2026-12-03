<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessCompleteRecord extends Model
{
    protected $table = 'b0986_record';

    protected $fillable = ['job_title', 'booked_for', 'due_on', 'priority_band', 'location_name', 'quantity_count'];

    protected $casts = ['booked_for' => 'datetime', 'due_on' => 'date'];
}
