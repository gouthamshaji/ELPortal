<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entity_person', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entity_id')->constrained('entities')->cascadeOnDelete();
            $table->foreignId('person_id')->constrained('persons')->cascadeOnDelete();
            $table->enum('role', ['Owner', 'Partner', 'Manager', 'Technician', 'Doctor', 'Other'])->default('Owner');
            $table->boolean('is_primary_contact')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['entity_id', 'person_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entity_person');
    }
};
