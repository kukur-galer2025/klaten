<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mentoring_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('session_code')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('network_profile_id')->constrained()->cascadeOnDelete();
            $table->string('topic');
            $table->text('description')->nullable();
            $table->date('preferred_date')->nullable();
            $table->string('format', 20)->default('online');
            $table->string('status', 20)->default('requested')->index();
            $table->dateTime('scheduled_at')->nullable();
            $table->string('location')->nullable()->comment('Meeting room or online link');
            $table->decimal('duration_hours', 4, 1)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mentoring_sessions');
    }
};
