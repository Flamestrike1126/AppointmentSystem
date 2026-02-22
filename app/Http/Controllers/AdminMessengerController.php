<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminMessengerController extends Controller
{
    public function index(Request $request)
{
    /**
     * LEFT PANEL USERS
     */
    $recentConversationUserIds = Conversation::query()
        ->selectRaw("
            CASE
                WHEN sender_role = 'admin' THEN receiver_id
                ELSE sender_id
            END AS user_id,
            MAX(created_at) AS last_message_at
        ")
        ->whereNotNull('sender_id')
        ->groupByRaw("
            CASE
                WHEN sender_role = 'admin' THEN receiver_id
                ELSE sender_id
            END
        ")
        ->orderByDesc('last_message_at')
        ->pluck('user_id')
        ->filter()
        ->values();

    $usersById = User::query()
        ->whereIn('id', $recentConversationUserIds)
        ->get()
        ->keyBy('id');

    $users = $recentConversationUserIds
        ->map(fn ($userId) => $usersById->get((int) $userId))
        ->filter()
        ->values();

    /**
     * ✅ UNREAD COUNTS (REPLY-BASED)
     * unread = user messages that have NO admin reply after them
     * group by sender_id to get number badge
     */
    $unreadCounts = Conversation::where('sender_role', 'user')
        ->whereNotExists(function ($q) {
            $q->select(DB::raw(1))
              ->from('conversations as admin_msgs')
              ->whereColumn('admin_msgs.receiver_id', 'conversations.sender_id')
              ->where('admin_msgs.sender_role', 'admin')
              ->whereColumn('admin_msgs.created_at', '>', 'conversations.created_at');
        })
        ->selectRaw('sender_id, COUNT(*) as unread_count')
        ->groupBy('sender_id')
        ->pluck('unread_count', 'sender_id');

    /**
     * SELECTED CONVERSATION
     */
    $selectedUserId = (int) $request->query('user');
    $messages = collect();
    $selectedUser = null;

    if ($selectedUserId) {
        $selectedUser = $users->firstWhere('id', $selectedUserId) ?? User::find($selectedUserId);
        $messages = Conversation::where(function ($q) use ($selectedUserId) {
            $q->where('sender_id', $selectedUserId)
              ->orWhere('receiver_id', $selectedUserId);
        })
        ->orderBy('created_at')
        ->get();
    }

    return view('admin.messenger.index', compact(
        'users',
        'messages',
        'selectedUserId',
        'selectedUser',
        'unreadCounts'
    ));
}

    public function messages(Request $request, User $user)
    {
        $lastId = max(0, (int) $request->query('last_id', 0));

        $messages = Conversation::with('sender:id,name')
            ->where(function ($q) use ($user) {
                $q->where('sender_id', $user->id)
                  ->orWhere('receiver_id', $user->id);
            })
            ->where('id', '>', $lastId)
            ->orderBy('id')
            ->get()
            ->map(function ($msg) use ($user) {
                $senderName = match ($msg->sender_role) {
                    'admin' => optional($msg->sender)->name ?? 'Admin',
                    'bot' => 'Dra. Charina Bot',
                    default => $user->name ?? (optional($msg->sender)->name ?? 'User'),
                };

                return [
                    'id' => $msg->id,
                    'sender_role' => $msg->sender_role,
                    'sender_name' => $senderName,
                    'message' => (string) ($msg->message ?? ''),
                    'image_path' => $msg->image_path ? asset(ltrim($msg->image_path, '/')) : null,
                    'created_at' => optional($msg->created_at)->toISOString(),
                    'time' => optional($msg->created_at)->format('h:i A'),
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'messages' => $messages,
        ]);
    }

    public function send(Request $request, $userId)
    {
        $request->validate([
            'message' => 'required|string|max:2000'
        ]);

        $adminId = auth()->id();

        try {
            /**
             * Find existing assigned admin (if any)
             */
            $conversation = Conversation::where(function ($q) use ($userId) {
                $q->where('sender_id', $userId)
                  ->orWhere('receiver_id', $userId);
            })
            ->whereNotNull('assigned_admin_id')
            ->orderBy('created_at', 'asc')
            ->first();

            $assignedAdminId = $conversation ? $conversation->assigned_admin_id : $adminId;

            /**
             * Prevent multiple admins replying
             */
            $recentAdminActivity = Conversation::where('assigned_admin_id', '!=', $adminId)
                ->where('sender_role', 'admin')
                ->where(function ($q) use ($userId) {
                    $q->where('receiver_id', $userId);
                })
                ->where('created_at', '>=', now()->subDay())
                ->exists();

            if ($recentAdminActivity) {
                return response()->json([
                    'success' => false,
                    'error' => 'Another admin replied recently. Please coordinate.'
                ], 423);
            }

            /**
             * ADMIN REPLY
             * 👉 This automatically clears the red dot
             * because unread logic is reply-based
             */
            $adminMessage = Conversation::create([
                'sender_id'         => $adminId,
                'receiver_id'       => $userId,
                'assigned_admin_id' => $assignedAdminId,
                'sender_role'       => 'admin',
                'message'           => $request->message,
            ]);

            return response()->json([
                'success' => true,
                'adminMessage' => [
                    'id' => $adminMessage->id,
                    'sender_role' => 'admin',
                    'message' => $adminMessage->message,
                    'created_at' => $adminMessage->created_at->toISOString(),
                    'time' => $adminMessage->created_at->format('h:i A'),
                    'sender_name' => auth()->user()->name,
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Admin message send failed', [
                'user_id' => $userId,
                'admin_id' => $adminId,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Failed to send message. Please try again.'
            ], 500);
        }
    }

    public function blockUser(Request $request, User $user)
    {
        if ($user->role === 'admin') {
            return back()->with('error', 'Admin accounts cannot be chat-blocked.');
        }

        $request->validate([
            'reason' => 'nullable|string|max:255',
        ]);

        $user->update([
            'is_chat_blocked' => true,
            'chat_blocked_at' => now(),
            'chat_block_reason' => $request->input('reason') ?: 'Blocked by admin from messenger.',
            'chat_blocked_by' => auth()->id(),
        ]);

        return back()->with('success', "{$user->name} is now blocked from sending chat messages.");
    }

    public function unblockUser(User $user)
    {
        $user->update([
            'is_chat_blocked' => false,
            'chat_blocked_at' => null,
            'chat_block_reason' => null,
            'chat_blocked_by' => null,
        ]);

        return back()->with('success', "{$user->name} can now send chat messages again.");
    }
}
