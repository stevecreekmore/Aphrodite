<?php

namespace App\Ai\Middleware;

use App\Exceptions\TokenQuotaExceededException;
use App\Models\AiTokenUsage;
use App\Models\User;
use Closure;
use Illuminate\Support\Facades\DB;
use Laravel\Ai\Prompts\AgentPrompt;

class EnforceTokenQuota
{
    /**
     * Handle the incoming agent prompt.
     */
    public function handle(AgentPrompt $prompt, Closure $next): mixed
    {
        $user = $this->resolveUser($prompt);

        if (! $user) {
            return $next($prompt);
        }

        if ($user->hasExceededTokenQuota()) {
            throw new TokenQuotaExceededException(
                plan: $user->subscription_plan,
                currentUsage: $user->currentTokenUsage()->totalBillableTokens(),
                limit: $user->subscription_plan->monthlyTokenLimit(),
            );
        }

        return $next($prompt)->then(function ($response) use ($user): void {
            $usage = $response->usage;

            if (! $usage) {
                return;
            }

            $period = now()->format('Y-m');

            AiTokenUsage::query()->firstOrCreate(
                ['user_id' => $user->id, 'period' => $period],
                [
                    'prompt_tokens' => 0,
                    'completion_tokens' => 0,
                    'cache_write_tokens' => 0,
                    'cache_read_tokens' => 0,
                    'reasoning_tokens' => 0,
                ]
            );

            AiTokenUsage::query()
                ->where('user_id', $user->id)
                ->where('period', $period)
                ->update([
                    'prompt_tokens' => DB::raw("prompt_tokens + {$usage->promptTokens}"),
                    'completion_tokens' => DB::raw("completion_tokens + {$usage->completionTokens}"),
                    'cache_write_tokens' => DB::raw("cache_write_tokens + {$usage->cacheWriteInputTokens}"),
                    'cache_read_tokens' => DB::raw("cache_read_tokens + {$usage->cacheReadInputTokens}"),
                    'reasoning_tokens' => DB::raw("reasoning_tokens + {$usage->reasoningTokens}"),
                ]);
        });
    }

    /**
     * Resolve the user from the agent prompt.
     */
    protected function resolveUser(AgentPrompt $prompt): ?User
    {
        $agent = $prompt->agent;

        if (method_exists($agent, 'conversationParticipant')) {
            $participant = $agent->conversationParticipant();

            if ($participant instanceof User) {
                return $participant;
            }
        }

        return null;
    }
}
