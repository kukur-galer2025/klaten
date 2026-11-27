<?php

namespace Tests\Feature;

use App\Models\Donation;
use App\Models\FinancialRecord;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinanceIntegrityTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_donation_waits_for_verification_then_lands_in_its_fund(): void
    {
        $this->post(route('donation.submit'), [
            'donor_name' => 'Ibu Sari',
            'type' => 'donasi',
            'amount' => 500000,
            'fund_category' => 'program_talenta',
            'payment_method' => 'transfer',
        ])->assertRedirect(route('donation'));

        $donation = Donation::sole();
        $this->assertSame('pending', $donation->status);
        $this->assertSame(0, FinancialRecord::count());

        $this->actingAs($this->userWithRole('staff_keuangan'))
            ->patch(route('admin.donations.confirm', $donation));

        $record = FinancialRecord::sole();
        $this->assertSame('program_talenta', $record->fund_category);
        $this->assertSame('income', $record->type);
        $this->assertEquals(500000, $record->amount);
    }

    public function test_confirming_twice_does_not_double_count(): void
    {
        $donation = Donation::factory()->create();
        $finance = $this->userWithRole('staff_keuangan');

        $this->actingAs($finance)->patch(route('admin.donations.confirm', $donation));
        $this->actingAs($finance)->patch(route('admin.donations.confirm', $donation));

        $this->assertSame(1, FinancialRecord::count());
    }

    public function test_manual_entries_need_approval_from_someone_else(): void
    {
        $executive = $this->userWithRole('eksekutif');

        $this->actingAs($executive)->post(route('admin.financial.store'), [
            'type' => 'expense',
            'fund_category' => 'operasional',
            'category' => 'Utilitas',
            'description' => 'Listrik November',
            'amount' => 750000,
            'transaction_date' => today()->toDateString(),
        ]);

        $record = FinancialRecord::sole();
        $this->assertSame('pending', $record->status);

        $this->actingAs($executive)->patch(route('admin.financial.approve', $record))->assertSessionHas('error');
        $this->assertSame('pending', $record->fresh()->status);

        $this->actingAs($this->userWithRole('super_admin'))->patch(route('admin.financial.approve', $record));
        $this->assertSame('approved', $record->fresh()->status);
    }

    public function test_finance_staff_cannot_approve_entries(): void
    {
        $record = FinancialRecord::factory()->create();

        $this->actingAs($this->userWithRole('staff_keuangan'))
            ->patch(route('admin.financial.approve', $record))
            ->assertSessionHas('error');

        $this->assertSame('pending', $record->fresh()->status);
    }

    public function test_approved_entries_cannot_be_deleted_and_withdrawn_ones_are_kept_for_audit(): void
    {
        $finance = $this->userWithRole('staff_keuangan');
        $approved = FinancialRecord::factory()->create(['status' => 'approved']);
        $pending = FinancialRecord::factory()->create();

        $this->actingAs($finance)->delete(route('admin.financial.destroy', $approved))->assertSessionHas('error');
        $this->assertNotSoftDeleted($approved);

        $this->actingAs($finance)->delete(route('admin.financial.destroy', $pending));
        $this->assertSoftDeleted($pending);
    }

    public function test_confirmed_donations_cannot_be_deleted(): void
    {
        $finance = $this->userWithRole('staff_keuangan');
        $donation = Donation::factory()->create();
        $donation->confirm($finance);

        $this->actingAs($finance)->delete(route('admin.donations.destroy', $donation))->assertSessionHas('error');

        $this->assertModelExists($donation);
    }
}
