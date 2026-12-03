<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileSharingClinicDiary extends Model
{
    protected $table = 'b0313_diary';

    protected $fillable = ['attachment_ref', 'next_step', 'diary_note', 'happened_at', 'follow_up_on', 'entry_body'];

    protected $casts = ['happened_at' => 'datetime', 'follow_up_on' => 'date'];
}
