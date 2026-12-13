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
        Schema::table('users', function (Blueprint $table) {
        $table->string('preferred_locale',5)->nullable();
        $table->string('phone_number',15)->nullable()->unique();
        $table->string('pending_phone_number',15)->nullable();
        $table->timestampTz('phone_verified_at')->nullable();
        $table->boolean('two_factor_enabled')->default(false);
        $table->string('two_factor_channel', 20)->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
