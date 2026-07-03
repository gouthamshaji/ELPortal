<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('installations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->restrictOnDelete();
            $table->date('install_date')->nullable();
            $table->decimal('sale_price', 10, 2)->default(0);
            $table->decimal('amc_amount', 10, 2)->default(0);
            $table->date('amc_start_date')->nullable();
            $table->date('amc_expiry_date')->nullable();
            $table->text('special_settings')->nullable();
            $table->text('features_enabled')->nullable();
            $table->foreignId('installed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            $table->softDeletes();

            $table->index('amc_expiry_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('installations');
    }
};
