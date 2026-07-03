<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entities', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200);
            $table->enum('type', ['Lab', 'Hospital', 'Clinic', 'Other'])->default('Lab');
            $table->string('phone_1', 20)->nullable();
            $table->string('phone_2', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->text('address')->nullable();
            $table->string('district', 50)->nullable();
            $table->string('state', 50)->default('Kerala');
            // referrer_id: no FK constraint yet; the referrers table arrives in a later phase.
            $table->unsignedBigInteger('referrer_id')->nullable();
            $table->enum('status', ['active', 'inactive', 'blacklisted'])->default('active');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index('name');
            $table->index('district');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entities');
    }
};
