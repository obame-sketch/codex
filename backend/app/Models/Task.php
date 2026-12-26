<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    public const PRIORITIES = ['faible', 'moyenne', 'élevée'];

    public const STATUSES = ['en attente', 'en cours', 'terminée'];

    public const STATUS_PENDING = 'en attente';

    public const STATUS_IN_PROGRESS = 'en cours';

    public const STATUS_COMPLETED = 'terminée';

    protected $fillable = [
        'title',
        'description',
        'due_date',
        'priority',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
