<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleBackupDiary extends Model
{
    protected $table = 'b0809_diary';

    protected $fillable = ['owner_name', 'location_name', 'follow_up_on', 'witness_name', 'minutes_spent', 'public_flag'];

    protected $casts = ['follow_up_on' => 'date', 'public_flag' => 'boolean'];
}
