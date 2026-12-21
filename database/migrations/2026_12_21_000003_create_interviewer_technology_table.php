<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('interviewer_technology', function (Blueprint $table) {
            $table->id();
            $table->foreignId('interviewer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('technology_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['interviewer_id', 'technology_id']);
        });
    }
    public function down(): void { Schema::dropIfExists('interviewer_technology'); }
};
