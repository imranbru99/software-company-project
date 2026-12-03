<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SoftwareCompanyProjectCash extends Model
{
    protected $table = 'b0853_cash';

    protected $fillable = ['reference_code', 'currency_code', 'money_note', 'due_on', 'tax_amount', 'method_name'];

    protected $casts = ['due_on' => 'date', 'tax_amount' => 'decimal:2'];
}
