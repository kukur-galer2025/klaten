<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bootcamp;
use App\Models\BootcampRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BootcampController extends Controller
{
    public function index(Request $request): View
    {
        $bootcamps = Bootcamp::withCount([
            'registrations',
            'approvedRegistrations',
            'registrations as pending_count' => fn ($query) => $query->where('status', 'pending'),
        ])
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->latest('start_date')
            ->paginate(12)
            ->withQueryString();

        return view('admin.bootcamps.index', compact('bootcamps'));
    }

    public function create(): View
    {
        return view('admin.bootcamps.create', [
            'bootcamp' => new Bootcamp(['format' => 'offline', 'category' => 'bisnis', 'status' => 'draft', 'max_participants' => 30, 'is_free' => true]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = Str::slug($data['title']).'-'.Str::lower(Str::random(5));

        $bootcamp = Bootcamp::create($data);

        return redirect()->route('admin.bootcamps.show', $bootcamp)->with('success', 'Bootcamp berhasil dibuat.');
    }

    public function show(Request $request, Bootcamp $bootcamp): View
    {
        $registrations = $bootcamp->registrations()
            ->with('user.member')
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.bootcamps.show', compact('bootcamp', 'registrations'));
    }

    public function edit(Bootcamp $bootcamp): View
    {
        return view('admin.bootcamps.edit', compact('bootcamp'));
    }

    public function update(Request $request, Bootcamp $bootcamp): RedirectResponse
    {
        $data = $this->validated($request, $bootcamp);

        $bootcamp->update($data);

        return redirect()->route('admin.bootcamps.show', $bootcamp)->with('success', 'Bootcamp diperbarui.');
    }

    public function destroy(Bootcamp $bootcamp): RedirectResponse
    {
        if ($bootcamp->approvedRegistrations()->exists()) {
            return back()->with('error', 'Bootcamp sudah memiliki peserta. Ubah status menjadi "Dibatalkan" alih-alih menghapus.');
        }

        $bootcamp->delete();

        return redirect()->route('admin.bootcamps.index')->with('success', 'Bootcamp dihapus.');
    }

    public function updateRegistration(Request $request, BootcampRegistration $registration): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected', 'attended', 'completed'])],
            'notes' => ['nullable', 'string', 'max:500'],
            'score' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        $allowedFrom = [
            'approved' => ['pending'],
            'rejected' => ['pending', 'approved'],
            'attended' => ['approved'],
            'completed' => ['approved', 'attended'],
        ];

        if (! in_array($registration->status, $allowedFrom[$data['status']], true)) {
            return back()->with('error', 'Perubahan status peserta tidak valid.');
        }

        $bootcamp = $registration->bootcamp;

        if ($data['status'] === 'approved' && $bootcamp->available_slots <= 0) {
            return back()->with('error', 'Kuota peserta sudah penuh.');
        }

        $registration->update(array_filter($data, fn ($value) => $value !== null));

        if ($data['status'] === 'approved' && $bootcamp->status === 'open' && $bootcamp->available_slots <= 0) {
            $bootcamp->update(['status' => 'full']);
        }

        return back()->with('success', 'Status peserta diperbarui menjadi '.BootcampRegistration::STATUS_LABELS[$data['status']].'.');
    }

    public function registrationPayment(Request $request, BootcampRegistration $registration): RedirectResponse
    {
        $data = $request->validate(['action' => ['required', Rule::in(['confirm', 'waive'])]]);

        if (! $registration->awaitsPayment()) {
            return back()->with('error', 'Pembayaran sudah diselesaikan.');
        }

        if ($data['action'] === 'waive') {
            $registration->waivePayment();

            return back()->with('success', 'Biaya peserta dibebaskan (beasiswa).');
        }

        $registration->confirmPayment($request->user());

        return back()->with('success', 'Pembayaran peserta dikonfirmasi.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Bootcamp $bootcamp = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'category' => ['required', Rule::in(array_keys(Bootcamp::CATEGORIES))],
            'mentor_name' => ['nullable', 'string', 'max:255'],
            'mentor_bio' => ['nullable', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i', 'after:start_time'],
            'format' => ['required', Rule::in(array_keys(Bootcamp::FORMATS))],
            'location' => ['nullable', 'required_if:format,offline,hybrid', 'string', 'max:255'],
            'meeting_link' => ['nullable', 'required_if:format,online,hybrid', 'url', 'max:255'],
            'max_participants' => ['required', 'integer', 'min:1', 'max:1000'],
            'fee' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(array_keys(Bootcamp::STATUS_LABELS))],
            'requirements' => ['nullable', 'string', 'max:2000'],
            'syllabus' => ['nullable', 'string', 'max:5000'],
            'thumbnail' => ['nullable', 'image', 'max:2048'],
        ]);

        $data['is_free'] = $request->boolean('is_free') || (float) ($data['fee'] ?? 0) <= 0;
        $data['fee'] = $data['is_free'] ? 0 : $data['fee'];

        unset($data['thumbnail']);

        if ($request->hasFile('thumbnail')) {
            if ($bootcamp?->thumbnail) {
                Storage::disk('public')->delete($bootcamp->thumbnail);
            }

            $data['thumbnail'] = $request->file('thumbnail')->store('bootcamps', 'public');
        }

        return $data;
    }
}
