<?php

namespace App\Ai\Agents;

use App\Ai\Middleware\EnforceTokenQuota;
use App\Ai\Tools\ListAgeAppropriateMatches;
use App\Ai\Tools\ListAstrologicalMatches;
use App\Ai\Tools\ListAttachmentStyleMatches;
use App\Models\User;
use Laravel\Ai\Concerns\RemembersConversations;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasMiddleware;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Promptable;
use Stringable;

class Aphrodite implements Agent, Conversational, HasMiddleware, HasTools
{
    use Promptable, RemembersConversations;

    protected User $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    /**
     * Get the agent's prompt middleware.
     */
    public function middleware(): array
    {
        return [
            new EnforceTokenQuota,
        ];
    }

    /**
     * Get the instructions that the agent should follow.
     */
    public function instructions(): Stringable|string
    {
        return 'You are a helpful match maker, your goal is to find the best match for the user.';
    }

    /**
     * Get the tools available to the agent.
     *
     * @return Tool[]
     */
    public function tools(): iterable
    {
        return [
            new ListAgeAppropriateMatches,
            new ListAstrologicalMatches,
            new ListAttachmentStyleMatches,
        ];
    }
}
