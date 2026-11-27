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
        Schema::create('network_contributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('network_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('mentoring_session_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->date('contributed_on');
            $table->string('activity');
            $table->decimal('hours', 5, 1)->nullable();
            $table->unsignedInteger('beneficiaries')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('network_contributions');
    }
};
