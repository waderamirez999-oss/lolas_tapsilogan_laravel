<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catering_requests', function (Blueprint $table) {
            $table->id();
            $table->string('customer');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('event_type');
            $table->date('event_date');
            $table->string('event_time')->nullable();
            $table->string('venue')->nullable();
            $table->unsignedInteger('pax');
            $table->json('dishes')->nullable();
            $table->text('notes')->nullable();
            $table->string('service')->nullable();
            $table->decimal('total', 10, 2)->default(0);
            $table->unsignedTinyInteger('status')->default(0); // 0 pending quote, 1 confirmed, 2 completed
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catering_requests');
    }
};
