<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('amc_renewals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('installation_id')->constrained('installations')->cascadeOnDelete();
            $table->date('renewal_date');
            $table->decimal('amount_charged', 10, 2);
            $table->decimal('amount_paid', 10, 2)->default(0);
            $table->decimal('balance', 10, 2)->default(0);
            $table->date('valid_from');
            $table->date('valid_until');
            $table->foreignId('collected_by')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('payment_mode', ['Cash', 'UPI', 'Bank Transfer', 'Cheque'])->default('Cash');
            $table->string('receipt_number', 50)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('renewal_date');
            $table->index('valid_until');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('amc_renewals');
    }
};
