<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileSharingClinicSupply extends Model
{
    protected $table = 'b0313_supply';

    protected $fillable = ['sku_code', 'last_cost', 'quality_ok', 'supply_note', 'tax_number', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'quality_ok' => 'boolean'];
}
