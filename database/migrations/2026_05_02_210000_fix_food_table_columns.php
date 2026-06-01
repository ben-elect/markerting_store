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
        Schema::table('food', function (Blueprint $table) {
            if (!Schema::hasColumn('food', 'user_id')) {
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
            }
            if (!Schema::hasColumn('food', 'name')) {
                $table->string('name');
            }
            if (!Schema::hasColumn('food', 'description')) {
                $table->text('description')->nullable();
            }
            if (!Schema::hasColumn('food', 'price')) {
                $table->decimal('price', 10, 2);
            }
            if (!Schema::hasColumn('food', 'image')) {
                $table->string('image')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('food', function (Blueprint $table) {
            if (Schema::hasColumn('food', 'image')) {
                $table->dropColumn('image');
            }
            if (Schema::hasColumn('food', 'price')) {
                $table->dropColumn('price');
            }
            if (Schema::hasColumn('food', 'description')) {
                $table->dropColumn('description');
            }
            if (Schema::hasColumn('food', 'name')) {
                $table->dropColumn('name');
            }
            if (Schema::hasColumn('food', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
        });
    }
};
