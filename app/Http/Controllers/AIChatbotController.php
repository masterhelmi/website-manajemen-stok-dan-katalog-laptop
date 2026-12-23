<?php

namespace App\Http\Controllers;

use App\Services\GroqService;
use Illuminate\Http\Request;

class AIChatbotController extends Controller
{
    public function askPublic(Request $request, GroqService $groq)
    {
        $data = $request->validate([
            'message' => 'required|string|max:1000',
            'history' => 'sometimes|array',
            'history.*.user' => 'required_with:history|string',
            'history.*.assistant' => 'sometimes|string',
        ]);

        $reply = $groq->ask($data['message'], $data['history'] ?? [], 'public');

        return response()->json(['reply' => $reply]);
    }

    public function askStaff(Request $request, GroqService $groq)
    {
        $data = $request->validate([
            'message' => 'required|string|max:1000',
            'history' => 'sometimes|array',
            'history.*.user' => 'required_with:history|string',
            'history.*.assistant' => 'sometimes|string',
        ]);

        $reply = $groq->ask($data['message'], $data['history'] ?? [], 'staff');

        return response()->json(['reply' => $reply]);
    }
}
