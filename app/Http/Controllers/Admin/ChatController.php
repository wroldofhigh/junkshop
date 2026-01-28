<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sellprod;
use App\Models\Message;
use App\Models\User;

class ChatController extends Controller
{


    public function index()
        {
    $user = auth()->user();
    
    // Get all the sellprods associated with the admin or seller, and eager load the latest message
    $sellprods = Sellprod::where('user_id', $user->id)
                         ->with(['messages' => function ($query) {
                             $query->orderBy('created_at', 'desc')->take(1); // Get the latest message
                         }])
                         ->get();
    
    // Prepare conversations array
    $conversations = [];
    
    foreach ($sellprods as $sellprod) {
        // Check if there's at least one message related to the sellprod
        $latestMessage = $sellprod->messages->first(); // Get the latest message
        
        if ($latestMessage) {
            // Only add sellprod to conversations if there's at least one message
            $conversations[] = [
                'sellprod' => $sellprod,
                'latest_message' => $latestMessage,
            ];
        }
    }
    
    return view('admin.coms', compact('conversations', 'user'));
}


     
    // Show the chat interface for admin and seller
    public function show(Sellprod $sellprod)
    {
        $user = auth()->user();

        // Check if the user is authorized to view this chat (admin or the seller)
        if ($user->id !== $sellprod->user_id && $user->id !== $sellprod->selling_id) {
            return redirect()->route('admin.dashboard')->with('error', 'You are not authorized to view this chat.');
        }

        // Get all messages related to this sellprod
        $messages = Message::where('sellprod_id', $sellprod->id)
            ->orderBy('created_at')
            ->get();

        return view('admin.chat', compact('sellprod', 'messages','user'));
    }

    // Store a new message
    public function store(Request $request, Sellprod $sellprod)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $user = auth()->user();
        if ($user->id !== $sellprod->user_id && $user->id !== $sellprod->selling_id) {
            return redirect()->route('admin.dashboard')->with('error', 'You are not authorized to view this chat.');
        }

        Message::create([
            'user_id' => auth()->id(),  // The current authenticated user (admin)
            'sellprod_id' => $sellprod->id,
            'message' => $request->message,
        ]);

        // Redirect back to the chat with a success message
        return redirect()->route('admin.chat', $sellprod->id)
            ->with('status', 'Message sent successfully!');
    }
  
    public function deleteAndRedirect(Sellprod $sellprod)
    {
        // You need to know how to get the buyerId. Assuming it's related to the sellprod
        $buyerId = $sellprod->user_id; // Assuming user_id is the buyer's ID
    
        // Delete all messages from the authenticated user for this product
        Message::where('sellprod_id', $sellprod->id)
            ->where('user_id', auth()->id())
            ->delete();
    
        // Redirect to the feedback page, passing both parameters
        return redirect()->route('admin.ratings', ['sellprod' => $sellprod->id, 'buyerId' => $buyerId])
                         ->with('success', 'Your messages have been deleted. Please leave your feedback.');
    }
    
}
