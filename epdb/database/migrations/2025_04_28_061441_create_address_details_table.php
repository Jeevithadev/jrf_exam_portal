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
        Schema::create('address_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Link to users table
            $table->string('correspondence_address_line_1');
            $table->string('correspondence_address_line_2')->nullable();
            $table->string('correspondence_city');
            $table->string('correspondence_state');
            $table->string('correspondence_pin_code');
            $table->string('correspondence_country');

            $table->boolean('same_as_correspondence')->default(false);

            $table->string('permanent_address_line_1');
            $table->string('permanent_address_line_2')->nullable();
            $table->string('permanent_city');
            $table->string('permanent_state');
            $table->string('permanent_pin_code');
            $table->string('permanent_country');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('address_details');
    }
};
