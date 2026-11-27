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
        Schema::table('stories', function (Blueprint $table) {
            $table->boolean('is_premium')->default(false)->after('is_published')->index();
            $table->decimal('price_usd', 8, 2)->nullable()->after('is_premium');
            $table->string('audio_file')->nullable()->after('price_usd');
            $table->boolean('audio_is_premium')->default(false)->after('audio_file')->index();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('membership_tier')->default('free')->after('role')->index();
            $table->timestamp('membership_expires_at')->nullable()->after('membership_tier');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stories', function (Blueprint $table) {
            $table->dropColumn(['is_premium', 'price_usd', 'audio_file', 'audio_is_premium']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['membership_tier', 'membership_expires_at']);
        });
    }
};
