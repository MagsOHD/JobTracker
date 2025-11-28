<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Application extends Model
{
    protected $fillable = [
        'user_id',
        'company_id',
        'job_title',
        'description',
        'job_url',
        'required_skills',
        'location',
        'contract_type',
        'salary',
        'status',
        'priority',
        'match_score',
        'source',
        'applied_at',
        'notes',
    ];

    protected $casts = [
        'required_skills' => 'array',
        'applied_at' => 'date',
        'match_score' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function interviews(): HasMany
    {
        return $this->hasMany(Interview::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }
}
