<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessCompleteDiary extends Model
{
    protected $table = 'b0986_diary';

    protected $fillable = ['entry_title', 'happened_at', 'location_name', 'cost_impact', 'next_step', 'diary_note'];

    protected $casts = ['happened_at' => 'datetime', 'cost_impact' => 'decimal:2'];
}
