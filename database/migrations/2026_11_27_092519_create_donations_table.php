<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->string('donation_code')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('donor_name');
            $table->string('donor_email')->nullable();
            $table->string('donor_phone')->nullable();
            $table->enum('type', ['donasi', 'sponsor', 'hibah', 'infaq', 'zakat'])->default('donasi');
            $table->decimal('amount', 15, 2);
            $table->enum('fund_category', ['sosial', 'operasional', 'program'])->default('sosial');
            $table->enum('payment_method', ['transfer', 'tunai', 'lainnya'])->default('transfer');
            $table->string('payment_proof')->nullable();
            $table->enum('status', ['pending', 'confirmed', 'rejected'])->default('pending');
            $table->text('notes')->nullable();
            $table->boolean('is_anonymous')->default(false);
            $table->date('donated_at');
            $table->foreignId('confirmed_by')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
