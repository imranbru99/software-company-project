<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SoftwareCompanyProjectRecord extends Model
{
    protected $table = 'b0853_record';

    protected $fillable = ['job_code', 'client_name', 'job_state', 'job_title', 'external_ref', 'sequence_no'];

    protected $casts = [];
}
