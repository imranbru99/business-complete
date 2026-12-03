<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessCompleteCash extends Model
{
    protected $table = 'b0986_cash';

    protected $fillable = ['money_title', 'payer_name', 'chase_on', 'receipt_sent', 'approved_flag', 'money_note'];

    protected $casts = ['chase_on' => 'date', 'receipt_sent' => 'boolean', 'approved_flag' => 'boolean'];
}
