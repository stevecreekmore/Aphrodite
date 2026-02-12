<?php

namespace App\Ai\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use App\Models\User;
use Illuminate\Container\Attributes\Auth;
use Stringable;

class ListAgeAppropriateMatches implements Tool
{
    public $users;
    /**
     * Get the description of the tool's purpose.
     */
    public function description(): Stringable|string
    {
        return 'List all users that are within 5 years of the user\'s age.';
    }

    /**
     * Execute the tool.
     */
    public function handle(Request $request): Stringable|string
    {
        $age = auth()->user()->age();

        $this->users = User::whereHas('profile', function ($query) use ($age) {
            $query->whereBetween('age', [$age - 5, $age + 5]);
        })
            ->where('id', '!=', auth()->id())
            ->with('profile')
            ->get();

        return $this->users->toJson();
    }

    /**
     * Get the tool's schema definition.
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'users' => $schema->string()->nullable(),
        ];
    }
}
