<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SoftwareCompanyProjectParty extends Model
{
    protected $table = 'b0853_party';

    protected $fillable = ['account_name', 'contact_name', 'money_amount', 'external_ref', 'source_name', 'sequence_no'];

    protected $casts = ['money_amount' => 'decimal:2'];
}
