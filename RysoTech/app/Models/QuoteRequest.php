<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteRequest extends Model
{
    public const STATUSES = ['pending', 'in_review', 'accepted', 'rejected'];

    protected $fillable = [
        'name', 'email', 'phone', 'company',
        'service', 'description', 'budget', 'deadline', 'status',
    ];

    protected $casts = ['budget' => 'decimal:2'];
}
