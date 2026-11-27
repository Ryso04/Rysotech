<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteRequest extends Model
{
    public const STATUSES = ['pending', 'in_review', 'accepted', 'rejected'];
    public const STATUS_LABELS = [
    'pending'   => 'En attente',
    'in_review' => 'En étude',
    'accepted'  => 'Acceptée',
    'rejected'  => 'Refusée',
];

public function getStatusLabelAttribute(): string
{
    return self::STATUS_LABELS[$this->status] ?? $this->status;
}

    protected $fillable = [
        'name', 'email', 'phone', 'company',
        'service', 'description', 'budget', 'deadline', 'status',
    ];

    protected $casts = ['budget' => 'decimal:2'];
}
