<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // unpaid = waiting for GCash, verifying = customer sent the reference, paid, pay_on_pickup
            $table->string('payment_status')->default('unpaid');
            $table->string('payment_ref')->nullable();    // GCash reference number
            $table->string('payment_proof')->nullable();  // screenshot (private file)
            $table->timestamp('paid_at')->nullable();
        });

        // Orders made before this update count as "pay on pickup" so the kitchen still sees them.
        DB::table('orders')->update(['payment_status' => 'pay_on_pickup']);
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['payment_status', 'payment_ref', 'payment_proof', 'paid_at']);
        });
    }
};
