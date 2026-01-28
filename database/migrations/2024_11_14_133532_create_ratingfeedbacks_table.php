<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    


    
    public function up(): void
    {
        Schema::create('ratingfeedbacks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sellprod_id')->constrained('sellprod')->onDelete('cascade'); // The product being rated
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Parent user leaving the feedback
            $table->foreignId('buyer_id')->constrained('users')->onDelete('cascade'); // The buyer being rated
            $table->integer('rating')->nullable(); // Rating (e.g., 1 to 5)
            $table->text('feedback')->nullable(); // The feedback content
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ratingfeedbacks');
    }
};
