<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tables that receive manual (non-gateway) payment tracking columns.
     *
     * @var list<string>
     */
    private array $tables = ['bookings', 'virtual_offices', 'coworking_reservations', 'bootcamp_registrations'];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach ($this->tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                $table->string('payment_status', 20)->default('unpaid');
                $table->timestamp('paid_at')->nullable();

                if ($tableName !== 'bootcamp_registrations') {
                    $table->string('payment_proof')->nullable();
                }
            });
        }

        Schema::table('virtual_offices', function (Blueprint $table) {
            $table->unsignedTinyInteger('duration_months')->default(1)->after('monthly_fee');
            $table->decimal('total_price', 12, 2)->default(0)->after('duration_months');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('virtual_offices', function (Blueprint $table) {
            $table->dropColumn(['duration_months', 'total_price']);
        });

        foreach ($this->tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                $table->dropColumn(['payment_status', 'paid_at']);

                if ($tableName !== 'bootcamp_registrations') {
                    $table->dropColumn('payment_proof');
                }
            });
        }
    }
};
