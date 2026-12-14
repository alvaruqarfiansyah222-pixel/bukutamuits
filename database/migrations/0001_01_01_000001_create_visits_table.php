<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visits', function (Blueprint $table) {
            $table->id();

            $table->string('visitor_type', 20);
            $table->string('name', 150);

            $table->string('nrp', 30)->nullable();
            $table->string('department', 120)->nullable();
            $table->string('study_program', 120)->nullable();
            $table->string('origin', 180)->nullable();

            $table->string('phone', 30);
            $table->string('purpose', 180);

            $table->string('meeting_with', 150)->nullable();
            $table->text('notes')->nullable();

            $table->dateTime('visited_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};