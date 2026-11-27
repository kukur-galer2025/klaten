<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FinancialRecord;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FinancialController extends Controller
{
    public function index(Request $request): View
    {
        $records = $this->filteredQuery($request)
            ->with('recordedBy')
            ->latest('transaction_date')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.financial.index', [
            'records' => $records,
            'funds' => $this->fundBalances(FinancialRecord::approved()->get()),
            'pendingApprovals' => FinancialRecord::with('recordedBy')->where('status', 'pending')->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.financial.create', ['record' => new FinancialRecord(['type' => 'expense', 'transaction_date' => today()])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['recorded_by'] = $request->user()->id;
        $data['status'] = 'pending';

        if ($request->hasFile('proof')) {
            $data['proof'] = $request->file('proof')->store('financial', 'local');
        }

        $record = FinancialRecord::create($data);

        return redirect()->route('admin.financial.show', $record)
            ->with('success', 'Catatan tersimpan dan menunggu persetujuan Eksekutif.');
    }

    public function show(FinancialRecord $financial): View
    {
        $financial->load(['recordedBy', 'approvedBy', 'reference']);

        return view('admin.financial.show', ['record' => $financial]);
    }

    public function edit(FinancialRecord $financial): View|RedirectResponse
    {
        if (! $financial->isEditable()) {
            return redirect()->route('admin.financial.show', $financial)
                ->with('error', 'Catatan yang sudah diproses tidak dapat diubah. Buat catatan koreksi bila perlu.');
        }

        return view('admin.financial.edit', ['record' => $financial]);
    }

    public function update(Request $request, FinancialRecord $financial): RedirectResponse
    {
        if (! $financial->isEditable()) {
            return redirect()->route('admin.financial.show', $financial)->with('error', 'Catatan ini tidak dapat diubah.');
        }

        $data = $this->validated($request);

        if ($request->hasFile('proof')) {
            if ($financial->proof) {
                Storage::disk('local')->delete($financial->proof);
            }

            $data['proof'] = $request->file('proof')->store('financial', 'local');
        }

        $financial->update($data);

        return redirect()->route('admin.financial.show', $financial)->with('success', 'Catatan diperbarui.');
    }

    /**
     * Only pending manual entries can be withdrawn; history is kept through soft deletes.
     */
    public function destroy(FinancialRecord $financial): RedirectResponse
    {
        if (! $financial->isEditable()) {
            return back()->with('error', 'Catatan yang sudah disetujui atau otomatis tidak dapat dihapus.');
        }

        $financial->delete();

        return redirect()->route('admin.financial.index')->with('success', 'Catatan ditarik kembali.');
    }

    public function approve(Request $request, FinancialRecord $financial): RedirectResponse
    {
        if (! $financial->canBeReviewedBy($request->user())) {
            return back()->with('error', 'Persetujuan harus dilakukan Eksekutif/Super Admin selain pencatat.');
        }

        $financial->update([
            'status' => 'approved',
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Catatan keuangan disetujui.');
    }

    public function reject(Request $request, FinancialRecord $financial): RedirectResponse
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:500']]);

        if (! $financial->canBeReviewedBy($request->user())) {
            return back()->with('error', 'Persetujuan harus dilakukan Eksekutif/Super Admin selain pencatat.');
        }

        $financial->update([
            'status' => 'rejected',
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
            'rejection_reason' => $data['reason'],
        ]);

        return back()->with('success', 'Catatan keuangan ditolak.');
    }

    public function report(Request $request): View
    {
        $year = (int) ($request->year ?: now()->year);
        $month = $request->month ? (int) $request->month : null;

        $records = FinancialRecord::approved()
            ->whereYear('transaction_date', $year)
            ->when($month, fn ($query) => $query->whereMonth('transaction_date', $month))
            ->orderBy('transaction_date')
            ->get();

        $byMonth = collect(range(1, 12))->mapWithKeys(function (int $monthNumber) use ($records): array {
            $monthRecords = $records->filter(fn (FinancialRecord $record): bool => $record->transaction_date->month === $monthNumber);
            $income = (float) $monthRecords->where('type', 'income')->sum('amount');
            $expense = (float) $monthRecords->where('type', 'expense')->sum('amount');

            return [$monthNumber => ['income' => $income, 'expense' => $expense, 'net' => $income - $expense]];
        });

        $byCategory = $records->groupBy(fn (FinancialRecord $record): string => $record->typeLabel().' · '.$record->category)
            ->map(fn (Collection $group): float => (float) $group->sum('amount'))
            ->sortDesc();

        $years = range(now()->year, now()->year - 4);

        return view('admin.financial.report', [
            'year' => $year,
            'month' => $month,
            'years' => $years,
            'byMonth' => $byMonth,
            'byCategory' => $byCategory,
            'funds' => $this->fundBalances($records),
            'totalIncome' => (float) $records->where('type', 'income')->sum('amount'),
            'totalExpense' => (float) $records->where('type', 'expense')->sum('amount'),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $records = $this->filteredQuery($request)->with('recordedBy')->orderBy('transaction_date')->get();
        $filename = 'keuangan-klaten-shelter-89-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($records): void {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Kode', 'Tanggal', 'Jenis', 'Kategori Dana', 'Kategori', 'Keterangan', 'Nominal', 'Status', 'Dicatat Oleh'], ';');

            foreach ($records as $record) {
                fputcsv($handle, [
                    $record->record_code,
                    $record->transaction_date->format('Y-m-d'),
                    $record->typeLabel(),
                    $record->fundCategoryLabel(),
                    $record->category,
                    $record->description,
                    number_format((float) $record->amount, 0, ',', '.'),
                    $record->statusLabel(),
                    $record->recordedBy?->name,
                ], ';');
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function filteredQuery(Request $request): Builder
    {
        return FinancialRecord::query()
            ->when($request->type, fn ($query, $type) => $query->where('type', $type))
            ->when($request->fund_category, fn ($query, $fund) => $query->where('fund_category', $fund))
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->when($request->month, fn ($query, $month) => $query->whereMonth('transaction_date', $month))
            ->when($request->year, fn ($query, $year) => $query->whereYear('transaction_date', $year));
    }

    /**
     * Income, expense and balance per separated fund.
     *
     * @param  Collection<int, FinancialRecord>  $records
     * @return array<string, array{label: string, income: float, expense: float, balance: float}>
     */
    private function fundBalances(Collection $records): array
    {
        return collect(FinancialRecord::FUND_CATEGORIES)->map(function (string $label, string $key) use ($records): array {
            $fundRecords = $records->where('fund_category', $key);
            $income = (float) $fundRecords->where('type', 'income')->sum('amount');
            $expense = (float) $fundRecords->where('type', 'expense')->sum('amount');

            return ['label' => $label, 'income' => $income, 'expense' => $expense, 'balance' => $income - $expense];
        })->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(array_keys(FinancialRecord::TYPES))],
            'fund_category' => ['required', Rule::in(array_keys(FinancialRecord::FUND_CATEGORIES))],
            'category' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:1'],
            'transaction_date' => ['required', 'date', 'before_or_equal:today'],
            'proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        unset($data['proof']);

        return $data;
    }
}
