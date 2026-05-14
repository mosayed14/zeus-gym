<?php

namespace App\Http\Controllers;

use App\Models\SupportConversation;
use App\Models\SupportMessage;
use App\Models\AiResponse;
use Illuminate\Http\Request;

class SupportChatController extends Controller
{
    // ---- User methods ----

    public function getOrCreateConversation(Request $request)
    {
        $conversation = SupportConversation::where('user_id', $request->user()->id)
            ->whereIn('status', ['open', 'waiting_admin'])
            ->latest()
            ->first();

        if (!$conversation) {
            $conversation = SupportConversation::create([
                'user_id' => $request->user()->id,
                'subject' => 'دعم فني',
                'status' => 'open',
            ]);
        }

        return response()->json(['conversation' => $conversation->load('messages')]);
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'conversation_id' => 'required|exists:support_conversations,id',
        ]);

        $conversation = SupportConversation::findOrFail($request->conversation_id);

        if ($conversation->user_id !== $request->user()->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Save user message
        $userMessage = SupportMessage::create([
            'conversation_id' => $conversation->id,
            'sender' => 'user',
            'message' => $request->message,
        ]);

        // AI response
        $aiResponse = $this->getAiResponse($request->message);

        if ($aiResponse['needs_admin']) {
            $conversation->update(['status' => 'waiting_admin']);
        }

        $aiMessage = SupportMessage::create([
            'conversation_id' => $conversation->id,
            'sender' => 'ai',
            'message' => $aiResponse['text'],
        ]);

        return response()->json([
            'user_message' => $userMessage,
            'ai_message' => $aiMessage,
            'needs_admin' => $aiResponse['needs_admin'],
            'status' => $conversation->status,
        ]);
    }

    public function getMessages(Request $request, $conversationId)
    {
        $conversation = SupportConversation::findOrFail($conversationId);

        if ($conversation->user_id !== $request->user()->id && !$request->user()->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        return response()->json([
            'messages' => $conversation->messages()->with('admin')->orderBy('created_at')->get(),
            'status' => $conversation->status,
        ]);
    }

    // ---- Admin methods ----

    public function adminIndex(Request $request)
    {
        $conversations = SupportConversation::with(['user', 'messages' => function ($q) {
            $q->latest()->limit(1);
        }])->orderByRaw("FIELD(status, 'waiting_admin', 'open', 'closed')")
            ->latest()
            ->paginate(20);

        return view('admin.support-chats.index', compact('conversations'));
    }

    public function adminConversation(Request $request, $id)
    {
        $conversation = SupportConversation::with(['user', 'messages.admin'])->findOrFail($id);
        return view('admin.support-chats.show', compact('conversation'));
    }

    public function adminReply(Request $request, $id)
    {
        $request->validate(['message' => 'required|string|max:2000']);

        $conversation = SupportConversation::findOrFail($id);

        SupportMessage::create([
            'conversation_id' => $conversation->id,
            'sender' => 'admin',
            'admin_id' => $request->user()->id,
            'message' => $request->message,
        ]);

        $conversation->update(['status' => 'open']);

        return response()->json(['success' => true]);
    }

    public function closeConversation(Request $request, $id)
    {
        $conversation = SupportConversation::findOrFail($id);
        $conversation->update(['status' => 'closed']);

        return response()->json(['success' => true]);
    }

    // ---- AI logic ----

    private function getAiResponse(string $message): array
    {
        $msg = mb_strtolower(trim($message));
        $rules = AiResponse::active()->orderBy('sort_order')->get();

        foreach ($rules as $rule) {
            $keywords = array_map('trim', explode(',', $rule->keywords));
            foreach ($keywords as $keyword) {
                if ($keyword !== '' && mb_strpos($msg, $keyword) !== false) {
                    return [
                        'text' => $rule->response,
                        'needs_admin' => $rule->needs_admin,
                    ];
                }
            }
        }

        return [
            'text' => 'آسف، مش فاهم سؤالك. ممكن توضح بشكل تاني؟ أو هنحولك للإدارة عشان يساعدوك.',
            'needs_admin' => true,
        ];
    }
}
