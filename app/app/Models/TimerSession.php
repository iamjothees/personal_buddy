<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TimerSession extends Model
{
    protected $fillable = ['status', 'accumulated_time', 'last_started_at'];

    public function logs(): HasMany
    {
        return $this->hasMany(TimerLog::class)->orderBy('created_at', 'desc');
    }
}
