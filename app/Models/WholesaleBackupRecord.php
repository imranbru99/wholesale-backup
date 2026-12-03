<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleBackupRecord extends Model
{
    protected $table = 'b0809_record';

    protected $fillable = ['order_no', 'account_name', 'channel_name', 'money_amount', 'handler_name', 'renewal_on'];

    protected $casts = ['money_amount' => 'decimal:2', 'renewal_on' => 'date'];
}
