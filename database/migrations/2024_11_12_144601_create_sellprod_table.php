<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sellprod', function (Blueprint $table) {
            $table->id();
            $table->foreignId('selling_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');  // Link to the 'users' table
            $table->string('first_name');
            $table->string('last_name');
            // Update 'category' to store multiple categories as a comma-separated string
            $table->text('category'); // Changed from enum to text for multiple categories
            // Update 'proof_image' to store multiple images as a JSON array
            $table->json('proof_image')->nullable(); // Store as JSON for multiple images
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending'); // Add approval status
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sellprod');
    }
};
