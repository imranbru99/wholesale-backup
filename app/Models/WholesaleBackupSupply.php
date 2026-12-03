<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleBackupSupply extends Model
{
    protected $table = 'b0809_supply';

    protected $fillable = ['sku_code', 'contact_name', 'min_order', 'warehouse_name', 'supply_note', 'tax_number'];

    protected $casts = [];
}
