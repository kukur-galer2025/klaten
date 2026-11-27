<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bootcamp_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bootcamp_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('registration_code')->unique();
            $table->enum('status', ['pending', 'approved', 'rejected', 'attended', 'completed', 'cancelled'])->default('pending');
            $table->text('motivation')->nullable();
            $table->decimal('fee_paid', 10, 2)->default(0);
            $table->string('payment_proof')->nullable();
            $table->decimal('score', 5, 2)->nullable();
            $table->string('certificate')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['bootcamp_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bootcamp_registrations');
    }
};
