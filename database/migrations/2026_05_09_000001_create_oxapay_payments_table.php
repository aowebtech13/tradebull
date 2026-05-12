<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Optional bookkeeping table for OxPay webhooks / reconciliation.
        // The main app logic updates `deposits` and `user_ledgers`,
        // but this table helps track OxPay transaction identifiers.
        Schema::create('oxapay_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('order_id')->index();
            $table->string('transaction_id')->nullable()->index();
            $table->string('status')->default('pending')->index();
            $table->decimal('amount', 18, 2);
            $table->decimal('final_amount', 18, 2);
            $table->json('raw_payload')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'order_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('oxapay_payments');
    }
};

