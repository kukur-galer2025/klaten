<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bootcamps', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->enum('category', ['bisnis', 'teknologi', 'kreatif', 'pertanian', 'kuliner', 'lainnya'])->default('bisnis');
            $table->string('mentor_name')->nullable();
            $table->string('mentor_bio')->nullable();
            $table->string('mentor_photo')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->enum('format', ['online', 'offline', 'hybrid'])->default('offline');
            $table->string('location')->nullable();
            $table->string('meeting_link')->nullable();
            $table->integer('max_participants')->default(30);
            $table->decimal('fee', 10, 2)->default(0);
            $table->boolean('is_free')->default(true);
            $table->string('thumbnail')->nullable();
            $table->enum('status', ['draft', 'open', 'full', 'ongoing', 'completed', 'cancelled'])->default('draft');
            $table->text('syllabus')->nullable();
            $table->text('requirements')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bootcamps');
    }
};
