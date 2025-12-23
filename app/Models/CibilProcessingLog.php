<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CibilProcessingLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'consumer_id',
        'event_type',
        'status',
        'message',
        'context',
        'error_message',
        'stack_trace',
        'attempt_number',
        'processed_at',
    ];

    public function consumer(): BelongsTo
    {
        return $this->belongsTo(Consumer::class);
    }

    protected function casts(): array
    {
        return [
            'context' => 'array',
            'processed_at' => 'datetime',
        ];
    }

    // Helper method to create log entries
    public static function createLog(
        int $consumerId,
        string $eventType,
        ?string $status = null,
        ?string $message = null,
        ?array $context = null,
        ?string $errorMessage = null,
        ?string $stackTrace = null,
        int $attemptNumber = 1
    ): self {
        return self::create([
            'consumer_id' => $consumerId,
            'event_type' => $eventType,
            'status' => $status,
            'message' => $message,
            'context' => $context,
            'error_message' => $errorMessage,
            'stack_trace' => $stackTrace,
            'attempt_number' => $attemptNumber,
            'processed_at' => now(),
        ]);
    }
}
