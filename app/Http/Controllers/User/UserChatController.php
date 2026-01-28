<?php

namespace App\Http\Controllers\User;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sellprod;
use App\Models\Message;
use App\Models\User;

class UserChatController extends Controller
{
    public function index()
    {
        $user = auth()->user();
 

    $sellprods = Sellprod::where('selling_id', $user->id)
                         ->with(['messages' => function ($query) {
                             $query->orderBy('created_at', 'desc')->take(1); // Get the latest message
                         }])
                         ->get();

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
        
        return view('user.commu', compact('conversations', 'user'));
    }

    public function show(Sellprod $sellprod)
    {
        $user = auth()->user();

    // Check if the user is authorized to view this chat (either the seller or the buyer/admin)
    if ($user->id !== $sellprod->user_id && $user->id !== $sellprod->selling_id) {
        return redirect()->route('user.dashboard')->with('error', 'You are not authorized to view this chat.');
    }
    $messages = Message::where('sellprod_id', $sellprod->id)->get();

        return view('user.chat', compact('sellprod', 'messages', 'user'));
    }
    




   // Store a new message
   public function store(Request $request, Sellprod $sellprod)
   {
       // Validate the input
       $request->validate([
           'message' => 'required|string|max:1000',
       ]);
   
       // Get the currently authenticated user
       $user = auth()->user();
   
       // Check if the user is authorized to view or participate in the chat
       if ($user->id !== $sellprod->user_id && $user->id !== $sellprod->selling_id) {
           return redirect()->route('user.dashboard')->with('error', 'You are not authorized to view this chat.');
       }
   
        Message::create([
            'user_id' => auth()->id(),  // The current authenticated user (admin)
            'sellprod_id' => $sellprod->id,
            'message' => $request->message,
        ]);

        // Redirect back to the chat with a success message
        return redirect()->route('user.chat', $sellprod->id)
            ->with('status', 'Message sent successfully!');

}

public function deletes(Sellprod $sellprod)
{
    // You need to know how to get the buyerId. Assuming it's related to the sellprod
    $buyerId = $sellprod->user_id; // Assuming user_id is the buyer's ID

    // Delete all messages from the authenticated user for this product
    Message::where('sellprod_id', $sellprod->id)
        ->where('user_id', auth()->id())
        ->delete();

    // Redirect to the feedback page, passing both parameters
    return redirect()->route('user.ratings', ['sellprod' => $sellprod->id, 'buyerId' => $buyerId])
                     ->with('success', 'Your messages have been deleted. Please leave your feedback.');
}


}
