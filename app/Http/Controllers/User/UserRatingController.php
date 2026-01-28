<?php


namespace App\Http\Controllers\User;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sellprod;
use App\Models\Ratingfeedback;
use App\Models\User;
use App\Models\Message;

class UserRatingController extends Controller
{
    public function create(Sellprod $sellprod, $buyerId)
    {
        $user = auth()->user();
        $seller = $sellprod->user;


        // Get the buyer
        $buyer = User::findOrFail($buyerId);

        return view('user.ratings', compact('sellprod', 'buyer','user'));
    }




public function store(Request $request, Sellprod $sellprod, $buyerId)
{
    // Validate the incoming data
    $request->validate([
        'rating' => 'required|integer|min:1|max:5',
        'feedback' => 'nullable|string|max:1000',
    ]);

    // Get the seller (selling_id refers to the actual seller)
    $seller = $sellprod->user;

    // Ensure that the logged-in user is the buyer, not the seller
    if ($seller->selling_id == Auth::id()) {
        return redirect()->route('admin.chat', ['sellprod' => $sellprod->id])
                         ->with('error', 'Sellers are not allowed to leave feedback for their own products.');
    }

    Ratingfeedback::create([ // Make sure you're using the correct model name
        'sellprod_id' => $sellprod->id,
        'user_id' =>   $sellprod->selling_id,  // Parent user leaving the feedback
        'buyer_id' => $buyerId,   // The buyer being rated
        'rating' => $request->rating,
        'feedback' => $request->feedback,
    ]);

    // Now, check if both parties have rated the product
    $buyerRating = Ratingfeedback::where('sellprod_id', $sellprod->id)
                                 ->where('buyer_id', $buyerId)
                                 ->first();
    
    $sellerRating = Ratingfeedback::where('sellprod_id', $sellprod->id)
                                  ->where('user_id', $seller->selling_id)
                                  ->first();

    // If both buyer and seller have rated the product, delete the chat messages
    if ($buyerRating && $sellerRating) {
        // Optionally: you could also mark the conversation as archived instead of deleting
        Message::where('sellprod_id', $sellprod->id)->delete(); // Delete chat messages

        // Redirect to the admin chat list with a success message
        return redirect()->route('user.commu')
                         ->with('success', 'Both parties have rated the product. Chat has been removed.');
    }

    // Redirect to the chat with a success message
    return redirect()->route('user.dashboard', ['sellprod' => $sellprod->id, 'buyerId' => $buyerId])

                         ->with('success', 'Feedback submitted successfully!');
}
}