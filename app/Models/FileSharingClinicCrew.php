<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileSharingClinicCrew extends Model
{
    protected $table = 'b0313_crew';

    protected $fillable = ['phone_no', 'hours_week', 'overtime_ok', 'crew_note', 'emergency_name', 'shift_name'];

    protected $casts = ['overtime_ok' => 'boolean'];
}
