<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_records', function (Blueprint $table) {
            $table->id();
            $table->string('record_code')->unique();
            $table->enum('type', ['income', 'expense'])->default('income');
            $table->enum('fund_category', ['sosial', 'produktif', 'operasional', 'program_talenta'])->default('operasional');
            $table->string('category');
            $table->string('description');
            $table->decimal('amount', 15, 2);
            $table->string('reference_type')->nullable()->comment('Model class name');
            $table->unsignedBigInteger('reference_id')->nullable()->comment('Related record ID');
            $table->date('transaction_date');
            $table->string('proof')->nullable();
            $table->foreignId('recorded_by')->constrained('users');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_records');
    }
};
