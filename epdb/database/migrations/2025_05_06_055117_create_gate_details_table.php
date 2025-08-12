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
        Schema::create('gate_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->boolean('has_gate_score')->default(false);
            $table->decimal('gate_marks', 5, 2)->nullable();
            $table->integer('gate_year')->nullable();
            $table->string('gate_subject')->nullable();
            $table->boolean('has_ugc_score')->default(false);
            $table->decimal('ugc_marks', 5, 2)->nullable();
            $table->integer('ugc_year')->nullable();
            $table->boolean('has_jest_score')->default(false);
            $table->decimal('jest_marks', 5, 2)->nullable();
            $table->integer('jest_year')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gate_details');
    }
};
