<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TimerLog extends Model
{
    protected $fillable = ['timer_session_id', 'action'];

    public function session(): BelongsTo
    {
        return $this->belongsTo(TimerSession::class, 'timer_session_id');
    }
}
