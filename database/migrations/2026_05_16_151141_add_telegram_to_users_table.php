<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            if (!Schema::hasColumn('users', 'telegram_chat_id')) {
                $table->string('telegram_chat_id')->nullable();
            }

            if (!Schema::hasColumn('users', 'telegram_link_token')) {
                $table->string('telegram_link_token')->nullable();
            }

            if (!Schema::hasColumn('users', 'telegram_connected')) {
                $table->boolean('telegram_connected')->default(false);
            }

        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            if (Schema::hasColumn('users', 'telegram_chat_id')) {
                $table->dropColumn('telegram_chat_id');
            }

            if (Schema::hasColumn('users', 'telegram_link_token')) {
                $table->dropColumn('telegram_link_token');
            }

            if (Schema::hasColumn('users', 'telegram_connected')) {
                $table->dropColumn('telegram_connected');
            }

        });
    }
};