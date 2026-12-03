<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleBackupCash extends Model
{
    protected $table = 'b0809_cash';

    protected $fillable = ['currency_code', 'approved_flag', 'issued_on', 'tax_amount', 'money_state', 'chase_on'];

    protected $casts = ['approved_flag' => 'boolean', 'issued_on' => 'date', 'tax_amount' => 'decimal:2', 'chase_on' => 'date'];
}
