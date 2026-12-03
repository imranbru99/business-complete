<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessCompleteSupply extends Model
{
    protected $table = 'b0986_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'last_cost', 'lead_days', 'contract_until', 'supply_note'];

    protected $casts = ['last_cost' => 'decimal:2', 'contract_until' => 'date'];
}
