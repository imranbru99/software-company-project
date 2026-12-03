<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SoftwareCompanyProjectDiary extends Model
{
    protected $table = 'b0853_diary';

    protected $fillable = ['location_name', 'follow_up_on', 'closed_flag', 'severity', 'public_flag', 'diary_note'];

    protected $casts = ['follow_up_on' => 'date', 'closed_flag' => 'boolean', 'public_flag' => 'boolean'];
}
