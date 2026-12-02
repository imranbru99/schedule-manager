<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduleRow extends Model
{
    protected $table = 'schedule_rows';

    protected $fillable = ['seq', 'label', 'for_date', 'fixed'];

    protected $casts = ['for_date' => 'date', 'fixed' => 'boolean'];
}
