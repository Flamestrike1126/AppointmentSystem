<?php 
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Conversation;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class ChatbotController extends Controller
{
    /**
     * Display chat view
     */
    public function index()
{
    $messages = Conversation::where(function($q) {
            $q->where('sender_id', Auth::id())                 // user messages
              ->orWhere('sender_role', 'bot')                  // bot messages
              ->orWhere(function($q2) {                       // admin messages for this user
                  $q2->where('sender_role', 'admin')
                     ->where('receiver_id', Auth::id());
              });
        })
        ->orderBy('created_at', 'asc')
        ->get();

    return view('partials.chatbot', compact('messages'));
}


    /**
     * Store a chat message
     */
   public function storeMessage(Request $request)
{
    $request->validate([
        'message' => 'nullable|string',
        'image_path' => 'nullable|string',
        'sender_role' => 'required|in:user,bot,admin',
        'receiver_id' => 'nullable|exists:users,id', // Only for admin messages
    ]);

    $senderId = $request->sender_role === 'user' ? Auth::id() :
               ($request->sender_role === 'bot' ? Auth::id() : $request->sender_id);

    $authUser = Auth::user();
    if ($request->sender_role === 'user' && $authUser && $authUser->isChatBlocked()) {
        return response()->json([
            'success' => false,
            'error' => 'Messaging is disabled for your account. Please contact the clinic admin.'
        ], 423);
    }

    $conversation = Conversation::create([
        'sender_id'   => $senderId,
        'sender_role' => $request->sender_role,
        'receiver_id' => $request->receiver_id ?? null,  // Only for admin messages
        'message'     => $request->message ?? '',
        'image_path'  => $request->image_path ?? null,  // Store image
    ]);

    return response()->json(['success' => true, 'conversation' => $conversation]);
}


    /**
     * Fetch all messages for this user (AJAX) - OPTIMIZED
     */
    public function fetchMessages(Request $request)
{
    $lastMessageId = (int) $request->query('last_message_id', 0);

    // Ensure that only the messages for the logged-in user are fetched
    $messages = Conversation::where(function($q) use ($lastMessageId) {
            $q->where('sender_id', Auth::id())            // User messages
              ->orWhere('sender_role', 'bot')             // Bot messages
              ->orWhere(function($q2) {                   // Admin messages directed to this user
                  $q2->where('sender_role', 'admin')
                     ->where('receiver_id', Auth::id()); // Only messages directed to the logged-in user
              });
        })
        ->where('id', '>', $lastMessageId)   // Only fetch newer messages
        ->orderBy('created_at', 'asc')       // Sort messages in ascending order
        ->get();

    // Add sender names based on role
    $senderIds = $messages->pluck('sender_id')->unique();
    $users = User::whereIn('id', $senderIds)->pluck('name', 'id');

    $messages = $messages->map(function($message) use ($users) {
        if (in_array($message->sender_role, ['user', 'admin'])) {
            $message->sender_name = $users[$message->sender_id] ?? ($message->sender_role === 'user' ? 'User' : 'Admin');
        } else {
            $message->sender_name = 'Dra. Charina Bot';
        }
        return $message;
    });

    return response()->json($messages);
}



    /**
     * Handle image attachments
     */
public function sendAttachment(Request $request)
{
    $request->validate([
        'attachment' => 'required|image|max:5120', // max 5MB
    ]);

    $authUser = Auth::user();
    if ($authUser && $authUser->isChatBlocked()) {
        return response()->json([
            'success' => false,
            'error' => 'Messaging is disabled for your account. Please contact the clinic admin.'
        ], 423);
    }

    $file = $request->file('attachment');
    $filename = uniqid() . '.' . $file->getClientOriginalExtension();
    
    // ✅ COPY TO PUBLIC FOLDER DIRECTLY (No storage symlink needed)
    $file->move(public_path('chat_attachments'), $filename);
    
    // ✅ DIRECT PUBLIC URL - No /storage/ prefix
    $publicUrl = '/chat_attachments/' . $filename;

    Conversation::create([
        'sender_id'   => Auth::id(),
        'sender_role' => 'user',
        'message'     => '', 
        'image_path'  => $publicUrl,  // Store DIRECT URL
    ]);

    return response()->json([
        'url'  => $publicUrl,  // /chat_attachments/xxx.png ✅
        'path' => $publicUrl,
    ]);
}


    /**
     * Fetch gallery images (for gallery selection)
     */
   public function fetchGallery()
{
    $userId = Auth::id();
    
    $images = \DB::table('tryon_images')
        ->where('user_id', $userId)
        ->orderBy('created_at', 'desc')
        ->orderBy('is_favorite', 'desc')
        ->limit(50)
        ->get(['id', 'image_path', 'is_favorite'])
        ->map(function($image) {
            // Handle FULL tryon path: "uploads/tryon/tryon_xxx.png"
            $fullPath = $image->image_path;
            $cleanFilename = basename($fullPath); // Just "tryon_xxx.png"
            
            return [
                'id' => $image->id,
                'image_path' => $cleanFilename,        // For chat display
                'original_path' => $fullPath,          // Full DB path
                'url' => '/chat_attachments/' . $cleanFilename  // Controller route
            ];
        });

    return response()->json($images);
}



    /**
     * Send a bot message after admin reply
     */
    private function sendBotMessage($userId)
{
    return Conversation::create([
        'sender_id'   => $userId,  // Use the user's sender_id for the bot message
        'receiver_id' => $userId,  // Set receiver_id to the user who initiated the conversation
        'sender_role' => 'bot',
        'message'     => 'Thank you for your message. Our admin will get back to you shortly.'
    ]);
}


    /**
     * Fetch ALL messages (Admin panel view)
     */
    public function fetch()
    {
        $messages = Conversation::withsb(['senderUser', 'assignedAdmin'])
            ->orderBy('created_at', 'desc')  // Show newest first for admin
            ->get()
            ->map(function ($msg) {
                // Set sender name based on the role
                if ($msg->sender_role === 'user') {
                    $senderName = optional($msg->senderUser)->name ?? 'User';
                } elseif ($msg->sender_role === 'admin') {
                    $senderName = optional($msg->assignedAdmin)->name ?? 'Admin';
                } else {
                    $senderName = 'Dra. Charina Bot';
                }

                return [
                    'id'          => $msg->id,
                    'sender_role' => $msg->sender_role,
                    'sender_name' => $senderName,
                    'message'     => $msg->message,
                    'image_path'  => $msg->image_path,
                    'created_at'  => $msg->created_at,
                ];
            });

        return response()->json($messages);
    }
   public function serveChatImage($filename) 
{
    $paths = [
        public_path('chat_attachments/' . $filename),                    // Chat public
        storage_path('app/public/chat_attachments/' . $filename),       // Chat storage  
        public_path('uploads/tryon/' . $filename),                      // Tryon public
        public_path('storage/tryon/' . $filename),                      // 🔥 YOUR TRYON IMAGES
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            return response()->file($path);
        }
    }
    
    abort(404, 'Image not found: ' . $filename);
}


}
