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
        Schema::table('upload_details', function (Blueprint $table) {
            $table->string('sslc_certificate');
            $table->string('hsc_certificate');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('upload_details', function (Blueprint $table) {
            $table->dropColumn('sslc_certificate');
            $table->dropColumn('hsc_certificate');
        });
    }
};
