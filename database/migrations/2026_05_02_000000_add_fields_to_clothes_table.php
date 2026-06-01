<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('clothes', 'name')) {
            Schema::table('clothes', function (Blueprint $table) {
                $table->string('name');
            });
        }

        if (!Schema::hasColumn('clothes', 'description')) {
            Schema::table('clothes', function (Blueprint $table) {
                $table->text('description')->nullable();
            });
        }

        if (!Schema::hasColumn('clothes', 'price')) {
            Schema::table('clothes', function (Blueprint $table) {
                $table->decimal('price', 10, 2);
            });
        }
    }

    public function down(): void
    {
        Schema::table('clothes', function (Blueprint $table) {
            $table->dropColumn(['name', 'description', 'price']);
        });
    }
};
