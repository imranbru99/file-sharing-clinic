<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileSharingClinicRecord extends Model
{
    protected $table = 'b0313_record';

    protected $fillable = ['chart_no', 'clinician_name', 'fee_amount', 'opened_on', 'priority_band', 'approved_flag'];

    protected $casts = ['fee_amount' => 'decimal:2', 'opened_on' => 'date', 'approved_flag' => 'boolean'];
}
