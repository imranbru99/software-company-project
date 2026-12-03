<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SoftwareCompanyProjectCrew extends Model
{
    protected $table = 'b0853_crew';

    protected $fillable = ['language_name', 'hourly_rate', 'hours_week', 'active_crew', 'review_on', 'crew_note'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean', 'review_on' => 'date'];
}
