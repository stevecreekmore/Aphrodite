<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiTokenUsage extends Model
{
    /** @use HasFactory<\Database\Factories\AiTokenUsageFactory> */
    use HasFactory;

    protected $table = 'ai_token_usage';

    protected $fillable = [
        'user_id',
        'period',
        'prompt_tokens',
        'completion_tokens',
        'cache_write_tokens',
        'cache_read_tokens',
        'reasoning_tokens',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function totalBillableTokens(): int
    {
        return $this->prompt_tokens + $this->completion_tokens;
    }
}
