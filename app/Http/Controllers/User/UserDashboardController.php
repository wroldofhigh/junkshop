<?php

namespace App\Http\Controllers\User;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Hash;
use App\Models\User;
use App\Models\Product;
use App\Models\Sellprod;
use App\Models\Ratingfeedback;
class UserDashboardController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user(); // Get the authenticated user

    // Get all admin users with their products using eager loading
    $adminsWithProducts = User::with('products') // Eager load the products relationship
        ->where('role', 'admin')
        ->get();

        foreach ($adminsWithProducts as $admin) {
            $admin->filteredRatings = $admin-> buyerRatings->filter(function($rating) use ($admin) {
                return $rating->user_id !== $admin->id; // Exclude admin's own ratings
            });

            $admin->averageRating = $admin->filteredRatings->isEmpty() ? null : $admin->filteredRatings->avg('rating');


        }
    return view('user.dashboard', compact('user', 'adminsWithProducts'));
    }



  // Show the form to submit a sale request to a specific admin
  public function show($user_id)
  {
    $user = auth()->user(); // Get the authenticated user
    
      $admin = User::findOrFail($user_id); // Find the admin by ID

 

      return view('user.sell', compact('admin','user')); // Show the sell form to the user
  }

  public function store(Request $request, $user_id)
  {
      // Validate the sale form data
      $validatedData = $request->validate([
          'first_name' => 'required|string|max:255',
          'last_name' => 'required|string|max:255',
          'category' => 'required|array', // Make sure category is an array
          'status' => 'nullable|in:pending,approved,rejected',
          'proof_image' => 'nullable|array', // Expect proof_image to be an array of files
          'proof_image.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048', // Validate each image file
      ]);
  
      // Handle multiple proof image uploads
      $proofImages = [];
      if ($request->hasFile('proof_image')) {
          foreach ($request->file('proof_image') as $file) {
              $filePath = $file->store('proofphoto', 'public');
              $proofImages[] = $filePath; // Store the file paths in an array
          }
      }
  
      // If no status is provided, set it to 'pending' by default
      if (empty($validatedData['status'])) {
          $validatedData['status'] = 'pending';
      }
  
      // Create the sale request
      Sellprod::create([
          'selling_id' => auth()->user()->id,
          'user_id' => $user_id, // The admin's ID
          'first_name' => $validatedData['first_name'],
          'last_name' => $validatedData['last_name'],
          'category' => implode(',', $validatedData['category']), // Convert array to a comma-separated string
          'status' => $validatedData['status'],
          'proof_image' => json_encode($proofImages), // Store the file paths as a JSON array
      ]);
  
      // Redirect back to the dashboard with a success message
      return redirect()->route('user.dashboard')->with('success', 'Sale request successfully submitted!');
  }
  


  public function showtransac()
  {
    $user = auth()->user(); // Get the authenticated user
    

      // Find the sell transaction by ID
      $sellprods = Sellprod::where('selling_id', $user->id)->get(); // display the authenticated


      return view('user.transac', compact('sellprods','user')); // Show the sell form to the user
  }

}
