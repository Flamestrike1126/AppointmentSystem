<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminMessengerController extends Controller
{
    public function index(Request $request)
    {
        /**
         * LEFT PANEL USERS
         */
        $users = Conversation::where('sender_role', 'user')
            ->select('sender_id')
            ->distinct()
            ->with('sender')
            ->get()
            ->pluck('sender')
            ->filter();

        /**
         * 🔴 UNREAD LOGIC (REPLY-BASED)
         * A conversation is UNREAD if:
         * - There is a USER message
         * - AND there is NO ADMIN reply AFTER it
         */
        $unreadUserIds = Conversation::where('sender_role', 'user')
            ->whereNotExists(function ($q) {
                $q->select(DB::raw(1))
                  ->from('conversations as admin_msgs')
                  ->whereColumn('admin_msgs.receiver_id', 'conversations.sender_id')
                  ->where('admin_msgs.sender_role', 'admin')
                  ->whereColumn('admin_msgs.created_at', '>', 'conversations.created_at');
            })
            ->pluck('sender_id')
            ->unique();

        /**
         * SELECTED CONVERSATION
         */
        $selectedUserId = $request->query('user');
        $messages = collect();

        if ($selectedUserId) {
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
            'unreadUserIds'
        ));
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
                    'message' => $adminMessage->message,
                    'created_at' => $adminMessage->created_at->format('Y-m-d H:i:s'),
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
}
