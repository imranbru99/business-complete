<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessCompleteParty extends Model
{
    protected $table = 'b0986_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'window_start', 'approved_flag', 'condition_note'];

    protected $casts = ['window_start' => 'datetime', 'approved_flag' => 'boolean'];
}
