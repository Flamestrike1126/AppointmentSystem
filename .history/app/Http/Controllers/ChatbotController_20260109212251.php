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
    $userId = Auth::id();

    $messages = Conversation::where(function ($q) use ($userId) {
        $q->where('sender_id', $userId)                 // User messages
          ->orWhere(function ($q2) use ($userId) {      // Bot messages ONLY for this user
              $q2->where('sender_role', 'bot')
                 ->where('receiver_id', $userId);
          })
          ->orWhere(function ($q2) use ($userId) {      // Admin replies to this user
              $q2->where('sender_role', 'admin')
                 ->where('receiver_id', $userId);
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
    // Validate the incoming request
    $validatedData = $request->validate([
        'message'    => 'string|max:500', // Removed nullable to ensure message is sent
        'image_path' => 'nullable|string|max:255',
    ]);

    $userId = Auth::id();

    try {
        // Log the validated data to check if it's correct
        \Log::info('Message data: ', $validatedData);

        // Store user message
        $conversation = Conversation::create([
            'sender_id'   => $userId,
            'sender_role' => 'user',
            'receiver_id' => null, // sent to bot/system
            'message'     => $validatedData['message'] ?? '',
            'image_path'  => $validatedData['image_path'] ?? null,
        ]);

        // Check if this is the first message from this user
        $isFirstMessage = !Conversation::where('sender_role', 'user')
            ->where('sender_id', $userId)
            ->where('id', '<', $conversation->id)
            ->exists();

        // Send bot greeting if first message
        if ($isFirstMessage) {
            $this->sendBotMessage($userId);
        }

        return response()->json([
            'success' => true,
            'conversation' => $conversation
        ]);
    } catch (\Exception $e) {
        // Log the error and return failure response
        \Log::error('Error storing conversation: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to store the message. Please try again.',
        ], 500);
    }
}




    /**
     * Fetch all messages for this user (AJAX) - OPTIMIZED
     */
    public function fetchMessages(Request $request)
    {
        $userId = Auth::id();
        $lastMessageId = (int) $request->query('last_message_id', 0);

        $messages = Conversation::where(function ($q) use ($userId) {
            $q->where('sender_id', $userId)
              ->orWhere(function ($q2) use ($userId) {
                  $q2->where('sender_role', 'bot')
                     ->where('receiver_id', $userId);
              })
              ->orWhere(function ($q2) use ($userId) {
                  $q2->where('sender_role', 'admin')
                     ->where('receiver_id', $userId);
              });
        })
        ->where('id', '>', $lastMessageId)
        ->orderBy('created_at', 'asc')
        ->get();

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

        $userId = Auth::id();

        $file = $request->file('attachment');
        $filename = uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('chat_attachments'), $filename);
        $publicUrl = '/chat_attachments/' . $filename;

        $conversation = Conversation::create([
            'sender_id'   => $userId,
            'sender_role' => 'user',
            'receiver_id' => null,   // sent to bot/system
            'message'     => '',
            'image_path'  => $publicUrl,
        ]);

        // Send bot greeting if first message (optional for image-only)
        $isFirstMessage = !Conversation::where('sender_role', 'user')
            ->where('sender_id', $userId)
            ->where('id', '<', $conversation->id)
            ->exists();

        if ($isFirstMessage) {
            $this->sendBotMessage($userId);
        }

        return response()->json([
            'url'  => $publicUrl,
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
        Conversation::create([
            'sender_id'   => null,       // bot
            'receiver_id' => $userId,    // send to this user
            'sender_role' => 'bot',
            'message'     => 'Hello! 👋 How can Dra. Charina help you today?'
        ]);
    }




    /**
     * Fetch ALL messages (Admin panel view)
     */
    public function fetch()
    {
        $messages = Conversation::with(['senderUser', 'assignedAdmin'])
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
