<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FacilityController extends Controller
{
    public function index()
    {
        $facilities = Facility::orderBy('name')->paginate(12);
        return view('admin.facilities.index', compact('facilities'));
    }

    public function create()
    {
        return view('admin.facilities.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:facilities,name'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        Facility::create($validated);

        return redirect()->route('admin.facilities.index')->with('feedback', [
            'type' => 'success',
            'title' => 'Fasilitas dibuat',
            'message' => 'Fasilitas baru berhasil ditambahkan.',
        ]);
    }

    public function edit(Facility $facility)
    {
        return view('admin.facilities.edit', compact('facility'));
    }

    public function update(Request $request, Facility $facility)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('facilities', 'name')->ignore($facility->id)],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $facility->update($validated);

        return redirect()->route('admin.facilities.index')->with('feedback', [
            'type' => 'success',
            'title' => 'Fasilitas diperbarui',
            'message' => 'Perubahan fasilitas telah disimpan.',
        ]);
    }

    public function destroy(Facility $facility)
    {
        $facility->rooms()->detach();
        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('feedback', [
            'type' => 'success',
            'title' => 'Fasilitas dihapus',
            'message' => 'Fasilitas telah dihapus.',
        ]);
    }
}