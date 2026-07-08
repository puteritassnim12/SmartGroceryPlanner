<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('recipes', function (Blueprint $table) {
            if (!Schema::hasColumn('recipes', 'ingredients')) {
                $table->text('ingredients')->nullable()->after('recipe_name');
            }
            if (!Schema::hasColumn('recipes', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('instructions');
                $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            }
        });
    }

    public function down(): void
    {
        Schema::table('recipes', function (Blueprint $table) {
            if (Schema::hasColumn('recipes', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
            if (Schema::hasColumn('recipes', 'ingredients')) {
                $table->dropColumn('ingredients');
            }
        });
    }
};
