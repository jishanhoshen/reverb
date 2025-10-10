<?php

namespace App\Http\Controllers;

use App\Events\MessageEvent;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class Controller
{
    /**
     * Send a message via WebSocket
     */
    public function sendMessage(Request $request): JsonResponse
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'from_mobile' => 'required|string',
            'to_mobile' => 'nullable|string'
        ]);

        \Log::info('Message received in controller:', [
            'message' => $request->message,
            'from_mobile' => $request->from_mobile,
            'to_mobile' => $request->to_mobile
        ]);

        // Broadcast the message
        broadcast(new MessageEvent(
            $request->message,
            $request->from_mobile,
            $request->to_mobile
        ));

        \Log::info('Message broadcasted successfully');

        return response()->json([
            'success' => true,
            'message' => 'Message sent successfully'
        ]);
    }

    /**
     * Get chat history (placeholder - you can implement database storage later)
     */
    public function getChatHistory(Request $request): JsonResponse
    {
        // For now, return empty array
        // Later you can implement database storage
        return response()->json([
            'success' => true,
            'messages' => []
        ]);
    }
}
