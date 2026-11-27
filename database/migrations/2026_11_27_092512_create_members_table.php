<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nik', 16)->unique();
            $table->string('full_name');
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('origin_city')->default('Klaten');
            $table->string('current_city')->nullable();
            $table->string('occupation')->nullable();
            $table->string('institution')->nullable();
            $table->enum('member_type', ['warga', 'umkm', 'profesional', 'generasi_muda'])->default('warga');
            $table->enum('status', ['pending', 'active', 'inactive', 'rejected'])->default('pending');
            $table->string('id_card_photo')->nullable();
            $table->string('profile_photo')->nullable();
            $table->text('notes')->nullable();
            $table->date('joined_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
