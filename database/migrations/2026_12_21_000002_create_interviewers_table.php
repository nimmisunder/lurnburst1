<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('interviewers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('designation');
            $table->string('company')->nullable();
            $table->unsignedTinyInteger('experience_years');
            $table->text('bio')->nullable();
            $table->unsignedInteger('hourly_rate')->default(199);
            $table->string('location')->nullable();
            $table->boolean('is_available')->default(false);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('interviewers'); }
};
