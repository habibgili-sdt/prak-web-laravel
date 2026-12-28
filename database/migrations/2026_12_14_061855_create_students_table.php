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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_study_id')
                ->constrained('program_studies')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->string('nim', 20)->unique();
            $table->string('name', 100);
            $table->string('email')->nullable();
            $table->unsignedSmallInteger('angkatan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }

};
