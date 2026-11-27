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
        Schema::create('network_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type', 20)->index()->comment('mentor, relawan, mitra');
            $table->string('name');
            $table->string('contact_person')->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('organization')->nullable();
            $table->string('position')->nullable();
            $table->string('expertise', 500)->nullable()->comment('Comma separated skills / fields');
            $table->string('partner_category', 30)->nullable();
            $table->text('bio')->nullable();
            $table->text('contribution_offer')->nullable();
            $table->string('availability')->nullable();
            $table->string('website')->nullable();
            $table->string('photo')->nullable();
            $table->boolean('is_public')->default(false);
            $table->boolean('share_contact')->default(false);
            $table->string('status', 20)->default('pending')->index();
            $table->text('notes')->nullable();
            $table->timestamp('data_consent_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('joined_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('network_profiles');
    }
};
