<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SoftwareCompanyProjectSupply extends Model
{
    protected $table = 'b0853_supply';

    protected $fillable = ['tax_number', 'pack_qty', 'preferred', 'min_order', 'contract_until', 'supply_note'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date'];
}
