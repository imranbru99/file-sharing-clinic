<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileSharingClinicParty extends Model
{
    protected $table = 'b0313_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'next_visit', 'patient_note', 'priority_band'];

    protected $casts = ['next_visit' => 'date'];
}
