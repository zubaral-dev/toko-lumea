<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    /**
     * Display the Admin Live Chat interface.
     */
    public function index(Request $request)
    {
        $customers = $this->getCustomerChatList();

        $selectedUserId = $request->query('user_id');
        $selectedCustomer = null;

        if ($selectedUserId) {
            $selectedCustomer = User::where('id', $selectedUserId)->first();
        }

        if (!$selectedCustomer && $customers->isNotEmpty()) {
            $selectedCustomer = $customers->first();
        }

        $messages = collect();
        if ($selectedCustomer) {
            $messages = ChatMessage::where('user_id', $selectedCustomer->id)
                ->orderBy('created_at', 'asc')
                ->get();
        }

        return view('admin.chat.index', compact('customers', 'selectedCustomer', 'messages'));
    }

    /**
     * Fetch messages for a specific customer in JSON.
     */
    public function getMessages(User $customer)
    {
        $messages = ChatMessage::where('user_id', $customer->id)
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($msg) {
                return [
                    'id' => $msg->id,
                    'is_admin' => (bool)$msg->is_admin,
                    'message' => $msg->message ?? '',
                    'attachment' => $msg->attachment ? asset('storage/' . $msg->attachment) : null,
                    'time' => $msg->created_at->format('H:i'),
                    'date' => $msg->created_at->format('d M Y'),
                ];
            });

        return response()->json([
            'customer' => [
                'id' => $customer->id,
                'name' => $customer->name,
                'email' => $customer->email,
                'phone' => $customer->phone ?? '-',
            ],
            'messages' => $messages,
        ]);
    }

    /**
     * Store admin reply to a customer.
     */
    public function reply(Request $request, User $customer)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $chat = ChatMessage::create([
            'user_id' => $customer->id,
            'is_admin' => true,
            'message' => trim($request->input('message')),
        ]);

        return response()->json([
            'success' => true,
            'message' => [
                'id' => $chat->id,
                'is_admin' => true,
                'message' => $chat->message,
                'time' => $chat->created_at->format('H:i'),
                'date' => $chat->created_at->format('d M Y'),
            ],
        ]);
    }

    /**
     * Return active conversations list for live polling.
     */
    public function conversations()
    {
        $customers = $this->getCustomerChatList();

        $data = $customers->map(function ($c) {
            return [
                'id' => $c->id,
                'name' => $c->name,
                'email' => $c->email,
                'last_message' => $c->last_message?->message,
                'last_message_is_admin' => (bool)$c->last_message?->is_admin,
                'last_message_time' => $c->last_message ? $c->last_message->created_at->diffForHumans() : null,
                'unread' => $c->last_message && !$c->last_message->is_admin,
            ];
        });

        return response()->json(['conversations' => $data]);
    }

    /**
     * Helper to get list of customers sorted by latest chat activity.
     */
    protected function getCustomerChatList()
    {
        // Get all users who have sent or received messages
        $chattedUserIds = ChatMessage::distinct()->pluck('user_id')->filter()->toArray();

        // Also fetch any users with role 'user'
        return User::where('role', 'user')
            ->where(function ($query) use ($chattedUserIds) {
                if (!empty($chattedUserIds)) {
                    $query->whereIn('id', $chattedUserIds);
                }
            })
            ->orWhere(function ($query) {
                // Include users who have at least one message even if role != user
                $query->whereHas('orders');
            })
            ->get()
            ->map(function ($user) {
                $lastMsg = ChatMessage::where('user_id', $user->id)->latest()->first();
                $user->last_message = $lastMsg;
                $user->last_message_at = $lastMsg ? $lastMsg->created_at : null;
                return $user;
            })
            // If they have messages, sort them by most recent message, then recent created
            ->sortByDesc(function ($user) {
                return $user->last_message_at ? $user->last_message_at->timestamp : ($user->created_at?->timestamp ?? 0);
            })
            ->values();
    }
}
