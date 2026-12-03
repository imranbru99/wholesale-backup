<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleBackupCrew extends Model
{
    protected $table = 'b0809_crew';

    protected $fillable = ['station_name', 'overtime_ok', 'badge_code', 'crew_note', 'shift_name', 'hours_week'];

    protected $casts = ['overtime_ok' => 'boolean'];
}
