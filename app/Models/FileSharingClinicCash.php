<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileSharingClinicCash extends Model
{
    protected $table = 'b0313_cash';

    protected $fillable = ['reference_code', 'currency_code', 'issued_on', 'net_amount', 'tax_amount', 'money_state'];

    protected $casts = ['issued_on' => 'date', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
