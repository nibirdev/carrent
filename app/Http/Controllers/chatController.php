<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Chat;
use App\Events\SendAdminMessage;
use App\Events\SendUserMessage;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class chatController extends Controller
{
    //
    // ✅ Agent → Admin
    public function sendMessageFromUserToAdmin(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'receiver_id' => 'required|exists:users,id',
        ]);

        $sender = Auth::user();

        if ($sender->role !== 'agent') {
            return response()->json(['error' => 'Unauthorized.'], 403);
        }

        $chat = new Chat();
        $chat->sender_id = $sender->id;
        $chat->receiver_id = $request->receiver_id;
        $chat->message = $request->message;
        $chat->seen = 0;
        $chat->save();

        event(new SendUserMessage($chat));

        return response()->json(['success' => true, 'message' => 'Message sent']);
    }

    // ✅ Admin → Agent
    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'receiver_id' => 'required|integer|exists:users,id',
        ]);

        $sender = Auth::user();

        if ($sender->role !== 'admin') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $chat = new Chat();
        $chat->sender_id = $sender->id;
        $chat->receiver_id = $request->receiver_id;
        $chat->message = $request->message;
        $chat->seen = 0;
        $chat->save();

        broadcast(new SendAdminMessage($chat))->toOthers();

        return response()->json(['success' => true, 'message' => 'Message sent']);
    }

    // ✅ Fetch all messages (Agent ↔ Admin) for Agent
    public function fetchMessagesFromUserToAdmin(Request $request)
    {
        $receiverId = $request->input('receiver_id');
        $senderId = Auth::id(); // logged-in agent

        $messages = Chat::where(function ($query) use ($senderId, $receiverId) {
            $query->where('sender_id', $senderId)
                ->where('receiver_id', $receiverId);
        })->orWhere(function ($query) use ($senderId, $receiverId) {
            $query->where('sender_id', $receiverId)
                ->where('receiver_id', $senderId);
        })->orderBy('created_at', 'asc')->get();

        return response()->json(['messages' => $messages]);
    }

    // ✅ Fetch all messages (Admin ↔ Agent) for Admin
    public function fetchMessages(Request $request)
    {
        $receiverId = $request->input('receiver_id');
        $senderId = Auth::id(); // logged-in admin

        $messages = Chat::where(function ($query) use ($senderId, $receiverId) {
            $query->where('sender_id', $senderId)
                ->where('receiver_id', $receiverId);
        })->orWhere(function ($query) use ($senderId, $receiverId) {
            $query->where('sender_id', $receiverId)
                ->where('receiver_id', $senderId);
        })->orderBy('created_at', 'asc')->get();

        return response()->json(['messages' => $messages]);
    }
}
