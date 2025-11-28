<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Interview extends Model
{
    protected $fillable = [
        'application_id',
        'contact_id',
        'type',
        'scheduled_at',
        'duration',
        'platform',
        'meeting_link',
        'preparation_notes',
        'feedback',
        'completed',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'completed' => 'boolean',
        'duration' => 'integer',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }
}
