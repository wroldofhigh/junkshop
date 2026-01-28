<?php
namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Sellprod;
use App\Models\Message;
use App\Models\Ratingfeedback;
use Hash;

class AdminDashboardController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();  // Get the authenticated user
        
        // Fetch the sellprods where the authenticated user is either the user or the seller
        $sellprods = Sellprod::with('user')  // Eager load 'user' relationship
            ->where(function ($query) use ($user) {
                $query->where('user_id', $user->id)
                      ->orWhere('selling_id', $user->id);
            })
            ->whereIn('status', ['pending'])
            ->get();
    
        // Fetch ratings related to the sellprods (you probably want to filter this by the user's products or buyers)
        $ratings = RatingFeedback::whereIn('buyer_id', $sellprods->pluck('selling_id')->toArray())  // Assuming you want to fetch ratings for the buyers of the sellprods
            ->get();
            foreach ($sellprods as $sellprod) {
                // Get all ratings related to this sellprod
                $prodRatings = $ratings->where('buyer_id', $sellprod->selling_id);  // Assuming buyer_id is the relation to selling_id
                $averageRating = $prodRatings->avg('rating');  // Calculate the average rating for this product
                
                // Add the average rating to the sellprod object (or store it separately)
                $sellprod->average_rating = $averageRating;
            }
        // Pass both sellprods and ratings to the view
        return view('admin.dashboard', compact('user', 'sellprods', 'ratings'));
    }
    
    

    


    public function transactionHistory()
    {
        // Get the currently authenticated user (admin)
        $user = auth()->user();
    
        // Get sellprods where the logged-in user is either the owner or the seller
        $sellprods = Sellprod::with(['user', 'seller'])
            ->where(function ($query) use ($user) {
                // Ensure only the admin's transactions are shown
                $query->where('user_id', $user->id)
                      ->orWhere('selling_id', $user->id);
            })
            ->whereIn('status', ['approved', 'rejected']) // Filter to only approved or rejected transactions
            ->get();
    
        // Return the view with the filtered transactions
        return view('admin.transac', compact('user', 'sellprods'));
    }
    



    public function updateStatus(Request $request, Sellprod $sellprod)
{
    $request->validate([
        'status' => 'required|in:approved,rejected',  // Validate status
    ]);

    // Update the status
    $sellprod->status = $request->input('status');
    $sellprod->save();

    // If the status is "approved", create a private message
    if ($sellprod->status === 'approved') {
        // Get the seller user (assuming you have a relationship like sellprod->user())
        $seller = $sellprod->user;

        // Create a private message
        Message::create([
            'user_id' => auth()->id(), // The admin or current authenticated user
            'sellprod_id' => $sellprod->id,
            'message' => 'Your selling status has been approved. You can now communicate with the buyer.',
        ]);

        // Redirect to chat
        return redirect()->route('admin.chat', ['sellprod' => $sellprod->id])
            ->with('status', 'Selling status approved. You can now communicate with the seller.');
    }

    // Otherwise, just return to the dashboard with a general success message
    return redirect()->route('admin.dashboard')->with('status', 'Selling status updated successfully!');
}
    

  
}
