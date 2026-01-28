<?php

namespace App\Http\Controllers\Main;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Superadmin;
use App\Models\User;
use App\Models\Sellprod;
use App\Models\Ratingfeedback;

class SuperAdminController extends Controller
{
    public function ratings()
    {
        // Get all users from the database
        $users = User::all();
        
        // Filter users with 'user' role
        $regularUsers = $users->where('role', 'user');
        
        // Filter admins with 'admin' role
        $admins = $users->where('role', 'admin');
        
        // Filter users who have ratings
        $usersWithRatings = $regularUsers->filter(function($user) {
            return $user->buyerRatings->isNotEmpty();  // Check if the user has any ratings
        });
        
        // Filter admins who have ratings
        $adminsWithRatings = $admins->filter(function($admin) {
            return $admin->buyerRatings->isNotEmpty();  // Check if the admin has any ratings
        });
        
        // Return a view with both users and admins with ratings
        return view('superadmin.ratings', compact('usersWithRatings', 'adminsWithRatings'));
    }
    
    
    public function nonratings()
    {
        // Get all users from the database
        $users = User::all();
        
        // Filter users with 'user' role and who do not have ratings
        $regularUsersWithoutRatings = $users->where('role', 'user')->filter(function($user) {
            return $user->buyerRatings->isEmpty();  // Only include users without ratings
        });
        
        // Filter admins with 'admin' role and who do not have ratings
        $adminsWithoutRatings = $users->where('role', 'admin')->filter(function($admin) {
            return $admin->buyerRatings->isEmpty();  // Only include admins without ratings
        });
        
        // Return a view with both users and admins without ratings or feedback
        return view('superadmin.nonratings', compact('regularUsersWithoutRatings', 'adminsWithoutRatings'));
    }
    



// Admin dashboard view (after login)
public function dashboard()
{
 // Get all users from the database
 $users = User::all();
 $admins = $users->where('role', 'admin');  // Assuming 'role' column holds 'admin'


 foreach ($admins as $admin) {
    $admin->filteredRatings = $admin-> buyerRatings->filter(function($rating) use ($admin) {
        return $rating->user_id !== $admin->id; // Exclude admin's own ratings
    });

    $admin->averageRating = $admin->filteredRatings->isEmpty() ? null : $admin->filteredRatings->avg('rating');


}

 // Return a view to display the users, passing the categorized users data
 return view('superadmin.dashboard', compact('admins'));
}


public function sellers()
{
    // Fetch all users, but only consider those with 'user' role (buyers in your case)
    $users = User::all();
    $regularUsers = $users->where('role', 'user');  // Assuming 'user' means buyers

    // Fetch all transactions (sellprods) for each seller
    foreach ($regularUsers as $user) {
        // Fetch all Sellprod transactions where the user is the seller (selling_id) or the buyer (user_id)
        $user->transactions = Sellprod::with(['user', 'seller']) // Load related user (buyer) and seller
            ->where('selling_id', $user->id)  // Transactions where this user is the seller
            ->orWhere('user_id', $user->id)   // Transactions where this user is the buyer
            ->whereIn('status', ['approved', 'rejected']) // Only approved or rejected transactions
            ->get();
        
        // Filter out admin's own ratings
        $user->filteredRatings = $user->buyerRatings->filter(function ($rating) use ($user) {
            return $rating->user_id !== $user->id; // Exclude admin's own ratings
        });

        // Calculate the average rating for the user
        $user->averageRating = $user->filteredRatings->isEmpty() ? null : $user->filteredRatings->avg('rating');
    }

    // Pass the users (buyers) with their transactions and ratings to the view
    return view('superadmin.sellerdash', compact('regularUsers'));
}
 


public function sellersinfo($id)
{
    // Fetch a single user (buyer/seller) based on the provided ID
    $user = User::findOrFail($id); // Find the user by ID or fail if not found

    // Fetch all transactions (Sellprod) for this specific user
    $user->transactions = Sellprod::with(['user', 'seller']) // Eager load the relationships
        ->where('selling_id', $user->id)  // Transactions where the user is the seller (selling_id)
        ->orWhere('user_id', $user->id)   // Transactions where the user is the buyer (user_id)
        ->whereIn('status', ['approved', 'rejected']) // Only approved or rejected transactions
        ->get();
    
    // Filter out admin's own ratings
    $user->filteredRatings = $user->buyerRatings->filter(function ($rating) use ($user) {
        return $rating->user_id !== $user->id; // Exclude admin's own ratings
    });

    // Calculate the average rating for this specific user
    $user->averageRating = $user->filteredRatings->isEmpty() ? null : $user->filteredRatings->avg('rating');

    // Pass the seller's data to the view
    return view('superadmin.sellerinfo', compact('user'));
}

public function buyerinfo($id)
{
    // Get the specific admin user by ID
    $admin = User::findOrFail($id); // Find the admin by ID or fail if not found


    $admin->transactions = Sellprod::with(['user', 'seller']) // Eager load the relationships
        ->where('selling_id', $admin->id)  // Transactions where the user is the seller (selling_id)
        ->orWhere('user_id', $admin->id)   // Transactions where the user is the buyer (user_id)
        ->whereIn('status', ['approved', 'rejected']) // Only approved or rejected transactions
        ->get();
    // Filter out the admin's own ratings
    $admin->filteredRatings = $admin->buyerRatings->filter(function ($rating) use ($admin) {
        return $rating->user_id !== $admin->id;  // Exclude admin's own ratings
    });

    // Calculate the average rating for the admin
    $admin->averageRating = $admin->filteredRatings->isEmpty() ? null : $admin->filteredRatings->avg('rating');

    // Return a view to display the admin's profile
    return view('superadmin.buyerinfo', compact('admin'));
}



   


    public function deleteAdmin($userId)
    {
        $user = User::findOrFail($userId);

        // Optionally, add a check to ensure you can't delete the superadmin or logged-in user
        if ($user->role === 'superadmin') {
            return redirect()->back()->with('error', 'You cannot delete the superadmin.');
        }

        $user->delete();

        return redirect()->route('superadmin.dashboard')->with('success', 'Junk Shop Owner deleted successfully.');
    }



    public function deleteUser($userId)
    {
        $user = User::findOrFail($userId);

        // Optionally, add a check to ensure you can't delete the superadmin or logged-in user
        if ($user->role === 'superadmin') {
            return redirect()->back()->with('error', 'You cannot delete the superadmin.');
        }

        $user->delete();

        return redirect()->route('superadmin.dashboard')->with('success', 'User deleted successfully.');
    }


}
