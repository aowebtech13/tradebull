<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('withdrawals')) {
            return;
        }

        Schema::create('withdrawals', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('method_id')->nullable();

            // Transaction reference
            $table->string('trx')->nullable()->unique();

            $table->double('amount', 20, 8)->default(0);
            $table->double('charge', 20, 8)->default(0);
            $table->double('rate', 20, 8)->default(0);

            $table->string('currency')->nullable();
            $table->double('final_amount', 20, 8)->nullable();

            // status values used by both apps in this repo
            $table->enum('status', ['pending', 'approved', 'rejected', 'active', 'inactive'])
                ->default('pending');

            $table->text('admin_feedback')->nullable();

            // store additional structured info
            $table->json('withdraw_information')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['method_id']);

            // Foreign keys (optional in case referenced tables differ across environments)
            // $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            // $table->foreign('method_id')->references('id')->on('payment_methods')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('withdrawals');
    }
};



