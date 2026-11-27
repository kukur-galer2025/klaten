<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Align donation fund categories with the financial ledger categories
     * (sosial, operasional, program_talenta) so funds stay separated.
     */
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->string('fund_category', 30)->default('sosial')->change();
        });

        DB::table('donations')->where('fund_category', 'program')->update(['fund_category' => 'program_talenta']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('donations')->where('fund_category', 'program_talenta')->update(['fund_category' => 'program']);

        Schema::table('donations', function (Blueprint $table) {
            $table->enum('fund_category', ['sosial', 'operasional', 'program'])->default('sosial')->change();
        });
    }
};
