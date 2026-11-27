<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('virtual_offices', function (Blueprint $table) {
            $table->id();
            $table->string('registration_code')->unique();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('business_name');
            $table->string('business_type')->nullable();
            $table->text('business_description')->nullable();
            $table->string('nib')->nullable()->comment('Nomor Induk Berusaha');
            $table->string('npwp')->nullable();
            $table->enum('plan', ['basic', 'standard', 'premium'])->default('basic');
            $table->decimal('monthly_fee', 10, 2)->default(0);
            $table->enum('status', ['pending', 'active', 'suspended', 'expired', 'rejected'])->default('pending');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->text('services_included')->nullable()->comment('JSON list of services');
            $table->string('business_logo')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('virtual_offices');
    }
};
