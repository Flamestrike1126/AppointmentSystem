<?php
namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Http\Request;

class AdminMessengerController extends Controller
{
    /**
     * Admin inbox – list users and messages
     */
    public function index(Request $request)
    {
        // Users who have sent at least one message
        $users = Conversation::where('sender_role', 'user')
            ->select('sender_id')
            ->distinct()
            ->with('sender')  // Load full user data for the sender
            ->get()
            ->pluck('sender')  // Get the sender relationship, which is now the full user data
            ->filter();

        $selectedUserId = $request->query('user');
        $messages = collect();

        if ($selectedUserId) {
            // Fetch all messages between the admin and the selected user
            $messages = Conversation::where(function ($q) use ($selectedUserId) {
                // Fetch all messages between this user and anyone (admin, bot)
                $q->where('sender_id', $selectedUserId)
                  ->orWhere('receiver_id', $selectedUserId);
            })
            ->orderBy('created_at')
            ->get();
        }

        return view('admin.messenger.index', compact('users', 'messages', 'selectedUserId'));
    }

    /**
     * Admin sends a reply
     * First admin to reply becomes owner
     */
    public function send(Request $request, $userId)
    {
        $request->validate([
            'message' => 'required|string'
        ]);

        $adminId = auth()->id();

        // Check if conversation already assigned
        $assignedAdminId = Conversation::where(function ($q) use ($userId) {
                $q->where('sender_id', $userId)
                  ->orWhere('receiver_id', $userId);
            })
            ->whereNotNull('assigned_admin_id')
            ->value('assigned_admin_id');

        // If another admin owns it → block reply
        if ($assignedAdminId && $assignedAdminId !== $adminId) {
            return response()->json([
                'error' => 'This conversation is already handled by another administrator.'
            ], 403);
        }

        // Create admin message
        $adminMessage = Conversation::create([
            'sender_id'         => $adminId,
            'receiver_id'       => $userId,
            'assigned_admin_id' => $assignedAdminId ?? $adminId,
            'sender_role'       => 'admin',
            'message'           => $request->message
        ]);

     

        return response()->json(['success' => true, 'adminMessage' => $adminMessage]);
    }

    /**
     * Create bot message after admin sends a reply
     */
    private function sendBotMessage($userId)
    {
        return Conversation::create([
            'sender_id'   => 0,  // Bot's identifier (you can use a fixed value for the bot)
            'receiver_id' => $userId,  // Set receiver_id to the user
            'sender_role' => 'bot',
            'message'     => 'Thank you for your message. Our admin will get back to you shortly.'
        ]);
    }
}
