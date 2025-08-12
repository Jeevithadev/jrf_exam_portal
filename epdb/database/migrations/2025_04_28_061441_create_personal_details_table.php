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
        Schema::create('personal_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Link to the users table
            $table->string('applied_for_category');
            $table->string('qualification');
            $table->string('fellowship');
            $table->string('father_name');
            $table->string('mother_name');
            $table->string('marital_status');
            $table->string('religion');
            $table->string('mother_tongue');
            $table->string('nationality');
            $table->string('exam_center_1')->nullable();
            $table->boolean('declaration')->nullable()->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personal_details');
    }
};
