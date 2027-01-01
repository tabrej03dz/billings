<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Code me ye table use hoti thi par banti kahin nahi thi. Live par pehle se hai to kuch nahi chhedega. */
    public function up(): void
    {
        if (Schema::hasTable('plan_payments')) {
            return;
        }

        Schema::create('plan_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('transaction_id')->unique();
            $table->string('payment_status', 30)->default('pending');
            $table->string('payment_gateway', 30)->nullable();
            $table->string('payment_method', 30)->nullable();
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->json('gateway_response')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Jaan-boojhkar khaali: payment ka record rollback me nahi mitna chahiye.
    }
};
