<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Destination;
use App\Models\Category;
use App\Models\DestinationImage;

class DestinationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $destinations = Destination::with('images')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        $mapDestinations = $destinations
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->map(function ($destination) {
                return [
                    'id' => $destination->id,
                    'name' => $destination->name,
                    'address' => $destination->address,
                    'latitude' => (float) $destination->latitude,
                    'longitude' => (float) $destination->longitude,
                ];
            })->values();

        return view('destinations.index', compact('destinations', 'mapDestinations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();

        return view('destinations.create', [
            'categories' => $categories,
            'destination' => null,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'description' => 'nullable',
            'address' => 'nullable',
            'contact' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $destination = Destination::create([
            'user_id' => auth()->id(),
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'address' => $request->address,
            'contact' => $request->contact,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'status' => 'draft',
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('destinations', 'public');

                $destination->images()->create([
                    'image_path' => $path,
                    'is_primary' => $index === 0,
                    'sort_order' => $index,
                ]);
            }
        }

        return redirect()->route('destinations.index')
            ->with('success', 'Destination berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    // public function show(string $id)
    // {
    //     //
    // }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $destination = Destination::where('user_id', auth()->id())->findOrFail($id);
        $categories = Category::all();

        return view('destinations.edit', compact('destination', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'description' => 'nullable',
            'address' => 'nullable',
            'contact' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $destination = Destination::where('user_id', auth()->id())->findOrFail($id);

        $destination->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'address' => $request->address,
            'contact' => $request->contact,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        return redirect()->route('destinations.index')
            ->with('success', 'Destinasi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $destination = Destination::where('user_id', auth()->id())->findOrFail($id);

        $destination->delete();

        return redirect()->route('destinations.index')
            ->with('success', 'Destinasi berhasil dihapus.');
    }

    public function evaluate(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string'],
            'category_id' => ['nullable'],
            'description' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
            'latitude' => ['nullable'],
            'longitude' => ['nullable'],
        ]);

        // Dummy logic dulu
        $details = [
            [
                'label' => 'Kategori',
                'value' => 'Wisata Alam',
                'match' => true,
                'note' => 'Kategori berhasil dikenali.'
            ],
            [
                'label' => 'Nama Wisata',
                'value' => $request->name ?: '-',
                'match' => true,
                'note' => 'Nama wisata relevan.'
            ],
            [
                'label' => 'Deskripsi',
                'value' => 'Wisata Budaya',
                'match' => false,
                'note' => 'Deskripsi mengandung unsur yang kurang selaras dengan kategori.'
            ],
            [
                'label' => 'Lokasi',
                'value' => $request->address ?: '-',
                'match' => true,
                'note' => 'Lokasi berhasil dibaca sistem.'
            ],
        ];

        return response()->json([
            'status' => 'warning',
            'title' => 'Perlu Perbaikan',
            'score' => 80,
            'summary' => 'Deskripsi masih belum sepenuhnya sesuai dengan kategori wisata yang dipilih.',
            'details' => $details,
        ]);
    }
}
