<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('room_id')->constrained()->onDelete('cascade');
            $table->date('check_in');
            $table->date('check_out');
            $table->integer('duration_days')->nullable();
            $table->enum('duration_type', ['night', 'month'])->default('night');
            $table->decimal('total_price', 12, 2)->default(0);
            $table->enum('status', ['pending', 'approved', 'rejected', 'checked_in', 'checked_out', 'cancelled'])->default('pending');
            $table->enum('purpose', ['kerja', 'kesehatan', 'pendidikan', 'sosial', 'lainnya'])->default('kerja');
            $table->text('notes')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
