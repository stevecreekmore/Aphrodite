<?php

namespace App\Http\Controllers;

use App\Ai\Agents\Aphrodite;
use App\Exceptions\TokenQuotaExceededException;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    public $conversationId;

    public function callAgent(Request $request): string
    {
        $validatedData = $request->validate(rules: [
            'message' => 'required|string',
        ]);

        try {
            $response = (new Aphrodite(auth()->user()))->forUser(auth()->user())
                ->prompt($validatedData['message']);
            $this->conversationId = $response->conversationId;

            return (string) $response;
        } catch (TokenQuotaExceededException $e) {
            abort(429, $e->getMessage());
        }
    }
}
