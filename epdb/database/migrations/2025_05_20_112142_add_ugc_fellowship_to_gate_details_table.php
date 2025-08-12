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
        Schema::table('gate_details', function (Blueprint $table) {
            $table->string('ugc_fellowship')->nullable()->after('has_ugc_score');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gate_details', function (Blueprint $table) {
            $table->dropColumn('ugc_fellowship');
        });
    }
};
