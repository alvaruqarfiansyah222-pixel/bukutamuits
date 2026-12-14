<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('visits', 'letter_level')) {
            Schema::table('visits', function (Blueprint $table) {
                $table->string('letter_level')->nullable();
            });
        }

        if (!Schema::hasColumn('visits', 'letter_type')) {
            Schema::table('visits', function (Blueprint $table) {
                $table->string('letter_type')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('visits', 'letter_type')) {
            Schema::table('visits', function (Blueprint $table) {
                $table->dropColumn('letter_type');
            });
        }

        if (Schema::hasColumn('visits', 'letter_level')) {
            Schema::table('visits', function (Blueprint $table) {
                $table->dropColumn('letter_level');
            });
        }
    }
};