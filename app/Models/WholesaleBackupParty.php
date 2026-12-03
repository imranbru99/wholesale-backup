<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleBackupParty extends Model
{
    protected $table = 'b0809_party';

    protected $fillable = ['account_name', 'contact_name', 'channel_name', 'window_end', 'tax_amount', 'external_ref'];

    protected $casts = ['window_end' => 'datetime', 'tax_amount' => 'decimal:2'];
}
