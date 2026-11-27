<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(Request $request): View
    {
        $rooms = Room::withCount(['bookings as guests_count' => fn ($query) => $query->where('status', 'checked_in')])
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->when($request->type, fn ($query, $type) => $query->where('type', $type))
            ->orderBy('room_number')
            ->paginate(12)
            ->withQueryString();

        return view('admin.rooms.index', compact('rooms'));
    }

    public function create(): View
    {
        return view('admin.rooms.create', ['room' => new Room(['floor' => 1, 'capacity' => 1, 'is_active' => true, 'status' => 'available'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('rooms', 'public');
        }

        $room = Room::create($data);

        return redirect()->route('admin.rooms.show', $room)->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function show(Room $room): View
    {
        $bookings = $room->bookings()->with('user')->latest('check_in')->paginate(10);

        return view('admin.rooms.show', compact('room', 'bookings'));
    }

    public function edit(Room $room): View
    {
        return view('admin.rooms.edit', compact('room'));
    }

    public function update(Request $request, Room $room): RedirectResponse
    {
        $data = $this->validated($request, $room);

        if ($request->hasFile('photo')) {
            if ($room->photo) {
                Storage::disk('public')->delete($room->photo);
            }

            $data['photo'] = $request->file('photo')->store('rooms', 'public');
        }

        $room->update($data);

        return redirect()->route('admin.rooms.show', $room)->with('success', 'Data kamar diperbarui.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        if ($room->activeBookings()->exists()) {
            return back()->with('error', 'Kamar masih memiliki booking aktif sehingga tidak dapat dihapus.');
        }

        $room->delete();

        return redirect()->route('admin.rooms.index')->with('success', 'Kamar dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Room $room = null): array
    {
        $data = $request->validate([
            'room_number' => ['required', 'string', 'max:20', Rule::unique('rooms')->ignore($room?->id)->whereNull('deleted_at')],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(array_keys(Room::TYPES))],
            'capacity' => ['required', 'integer', 'min:1', 'max:50'],
            'price_per_night' => ['required', 'numeric', 'min:0'],
            'price_per_month' => ['required', 'numeric', 'min:0'],
            'floor' => ['required', 'integer', 'min:1'],
            'facilities' => ['nullable', 'string', 'max:1000'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in(array_keys(Room::STATUS_LABELS))],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        unset($data['photo']);

        return $data;
    }
}
