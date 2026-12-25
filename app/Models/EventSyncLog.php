<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventSyncLog extends Model
{
    protected $fillable = ['event_source_id', 'trigger', 'status', 'imported_count', 'error_summary', 'started_at', 'finished_at'];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
        ];
    }

    public function eventSource(): BelongsTo
    {
        return $this->belongsTo(EventSource::class);
    }
}
