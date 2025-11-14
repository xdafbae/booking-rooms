<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RoomRequest;
use App\Models\Room;
use App\Models\RoomPhoto;
use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->string('q')->toString();
        $perPage = (int)($request->input('per_page', 10)) ?: 10;

        $query = Room::query()->with(['photos', 'facilities']);

        if ($q) {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('type', 'like', "%{$q}%")
                  ->orWhere('status', 'like', "%{$q}%")
                  ->orWhere('description', 'like', "%{$q}%");
            });
        }

        $rooms = $query->orderByDesc('created_at')->paginate($perPage)->withQueryString();

        return view('admin.rooms.index', compact('rooms'));
    }

    public function create(): View
    {
        $facilities = Facility::orderBy('name')->get();
        return view('admin.rooms.create', compact('facilities'));
    }

    public function store(RoomRequest $request)
    {
        $room = Room::create($request->validated());

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                $path = $file->store('rooms', 'public');
                $room->photos()->create(['path' => $path]);
            }
        }

        $room->facilities()->sync($request->input('facilities', []));

        return redirect()
            ->route('admin.rooms.index')
            ->with('feedback', [
                'type' => 'success',
                'title' => 'Room berhasil dibuat',
                'message' => 'Data kamar baru telah ditambahkan.',
                'buttonText' => 'Kembali ke Rooms',
                'buttonHref' => route('admin.rooms.index'),
            ]);
    }

    public function edit(Room $room): View
    {
        $room->load(['photos', 'facilities']);
        $facilities = Facility::orderBy('name')->get();
        return view('admin.rooms.edit', compact('room', 'facilities'));
    }

    public function update(RoomRequest $request, Room $room)
    {
        $room->update($request->validated());

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                $path = $file->store('rooms', 'public');
                $room->photos()->create(['path' => $path]);
            }
        }

        $room->facilities()->sync($request->input('facilities', []));

        return redirect()
            ->route('admin.rooms.index')
            ->with('feedback', [
                'type' => 'success',
                'title' => 'Room berhasil diperbarui',
                'message' => 'Perubahan data kamar telah disimpan.',
                'buttonText' => 'Kembali ke Rooms',
                'buttonHref' => route('admin.rooms.index'),
            ]);
    }

    public function destroy(Room $room)
    {
        foreach ($room->photos as $photo) {
            Storage::disk('public')->delete($photo->path);
        }

        $room->facilities()->detach();

        $room->delete();

        return redirect()
            ->route('admin.rooms.index')
            ->with('feedback', [
                'type' => 'success',
                'title' => 'Room berhasil dihapus',
                'message' => 'Data kamar telah dihapus.',
                'buttonText' => 'Kembali ke Rooms',
                'buttonHref' => route('admin.rooms.index'),
            ]);
    }
}