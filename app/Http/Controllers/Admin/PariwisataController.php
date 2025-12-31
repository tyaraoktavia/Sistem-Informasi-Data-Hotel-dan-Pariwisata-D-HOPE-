<?php

// ========================================
// File: app/Http/Controllers/Admin/PariwisataController.php
// ========================================

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pariwisata;
use App\Models\PariwisataImage;
use App\Models\PariwisataFacility;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\Image;

class PariwisataController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isSuperAdmin()) {
            $pariwisatas = Pariwisata::with(['images', 'creator'])
                ->withCount('reviews')
                ->latest()
                ->paginate(10);
        } else {
            $pariwisatas = Pariwisata::where('id', $user->pariwisata_id)
                ->with(['images'])
                ->withCount('reviews')
                ->latest()
                ->paginate(10);
        }

        return view('admin.pariwisata.index', compact('pariwisatas'));
    }

    public function create()
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Hanya Super Admin yang dapat menambah pariwisata.');
        }

        return view('admin.pariwisata.create');
    }

    public function store(Request $request)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'address' => 'required|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'website' => 'nullable',
            'facebook' => 'nullable|url',
            'instagram' => 'nullable|url',
            'twitter' => 'nullable|url',
            'youtube' => 'nullable|url',
            'ticket_price' => 'nullable|numeric|min:0',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:1024',

            // Facilities
            'facilities' => 'nullable|array',
            'facilities.*' => 'string|max:255',

            // Admin account
            'create_admin' => 'nullable|boolean',
            'admin_username' => 'required_if:create_admin,1|nullable|string|max:255|unique:users,username',
            'admin_name' => 'required_if:create_admin,1|nullable|string|max:255',
            'admin_email' => 'required_if:create_admin,1|nullable|email|unique:users,email',
            'admin_password' => 'required_if:create_admin,1|nullable|string|min:8',
            'admin_phone' => 'nullable|string|max:20',
        ], [
            'images.*.required' => 'Minimal satu gambar harus diupload.',
            'images.*.image' => 'File harus berupa gambar.',
            'images.*.max' => 'Ukuran gambar maksimal 1 MB.',
            'images.*.mimes' => 'Format gambar hanya boleh JPEG, PNG, atau JPG.',
        ]);

        DB::beginTransaction();
        try {
            // Create pariwisata
            $pariwisata = Pariwisata::create([
                'name' => $validated['name'],
                'description' => $validated['description'],
                'address' => $validated['address'],
                'latitude' => $validated['latitude'] ?? null,
                'longitude' => $validated['longitude'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'email' => $validated['email'] ?? null,
                'website' => $validated['website'] ?? null,
                'facebook' => $validated['facebook'] ?? null,
                'instagram' => $validated['instagram'] ?? null,
                'twitter' => $validated['twitter'] ?? null,
                'youtube' => $validated['youtube'] ?? null,
                'ticket_price' => $validated['ticket_price'] ?? null,
                'created_by' => auth()->id(),
            ]);

            // Upload images
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $image) {
                    $path = $image->store('pariwisata', 'public');

                    PariwisataImage::create([
                        'pariwisata_id' => $pariwisata->id,
                        'image_path' => $path,
                        'is_primary' => $index === 0,
                        'order' => $index,
                    ]);
                }
            }

            // Add facilities
            if (!empty($validated['facilities'])) {
                foreach ($validated['facilities'] as $facility) {
                    PariwisataFacility::create([
                        'pariwisata_id' => $pariwisata->id,
                        'name' => $facility,
                    ]);
                }
            }

            // Create admin account if requested
            if ($request->create_admin) {
                User::create([
                    'username' => $validated['admin_username'],
                    'name' => $validated['admin_name'],
                    'email' => $validated['admin_email'],
                    'password' => Hash::make($validated['admin_password']),
                    'phone' => $validated['admin_phone'] ?? null,
                    'role' => 'pariwisata_admin',
                    'pariwisata_id' => $pariwisata->id,
                ]);
            }

            DB::commit();
            return redirect()->route('admin.pariwisata.index')
                ->with('success', 'Pariwisata berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->withErrors(['error' => 'Gagal menambah pariwisata: ' . $e->getMessage()]);
        }
    }

    public function show(Pariwisata $pariwisata)
    {
        $user = auth()->user();

        if (!$user->isSuperAdmin() && $user->pariwisata_id !== $pariwisata->id) {
            abort(403);
        }

        $pariwisata->load([
            'images',
            'facilities',
            'reviews' => function ($query) {
                $query->latest()->take(10);
            }
        ]);

        return view('admin.pariwisata.show', compact('pariwisata'));
    }

    public function edit(Pariwisata $pariwisata)
    {
        $user = auth()->user();

        if (!$user->isSuperAdmin() && $user->pariwisata_id !== $pariwisata->id) {
            abort(403);
        }

        $pariwisata->load(['images', 'facilities']);

        return view('admin.pariwisata.edit', compact('pariwisata'));
    }

    public function update(Request $request, Pariwisata $pariwisata)
    {
        $user = auth()->user();

        if (!$user->isSuperAdmin() && $user->pariwisata_id !== $pariwisata->id) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'address' => 'required|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'website' => 'nullable',
            'facebook' => 'nullable|url',
            'instagram' => 'nullable|url',
            'twitter' => 'nullable|url',
            'youtube' => 'nullable|url',
            'ticket_price' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        // Update data pariwisata
        $pariwisata->update($validated);

        // Handle fasilitas baru yang ditambahkan
        if ($request->has('facilities_new')) {
            foreach ($request->facilities_new as $facilityName) {
                if (!empty(trim($facilityName))) {
                    PariwisataFacility::create([
                        'pariwisata_id' => $pariwisata->id,
                        'name' => trim($facilityName),
                    ]);
                }
            }
        }

        // Handle fasilitas yang dihapus
        if ($request->has('facilities_delete')) {
            PariwisataFacility::whereIn('id', $request->facilities_delete)
                ->where('pariwisata_id', $pariwisata->id)
                ->delete();
        }

        return redirect()->route('admin.pariwisata.edit', $pariwisata)
            ->with('success', 'Pariwisata berhasil diupdate!');
    }
    public function destroy(Pariwisata $pariwisata)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403);
        }

        try {
            \Illuminate\Support\Facades\DB::beginTransaction();

            // Hapus reviews terkait
            $pariwisata->reviews()->delete();

            // Hapus pariwisata (akan mentrigger cascade delete untuk images dan facilities)
            $pariwisata->delete();

            \Illuminate\Support\Facades\DB::commit();

            return redirect()->route('admin.pariwisata.index')
                ->with('success', 'Pariwisata berhasil dihapus!');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            return back()->with('error', 'Gagal menghapus pariwisata: ' . $e->getMessage());
        }
    }

    public function uploadImages(Request $request, Pariwisata $pariwisata)
    {
        $user = auth()->user();

        if (!$user->isSuperAdmin() && $user->pariwisata_id !== $pariwisata->id) {
            abort(403);
        }

        $request->validate([
            'images.*' => 'required|image|mimes:jpeg,png,jpg|max:1024',
        ], [
            'images.*.required' => 'Minimal satu gambar harus diupload.',
            'images.*.image' => 'File harus berupa gambar.',
            'images.*.max' => 'Ukuran gambar maksimal 1 MB.',
            'images.*.mimes' => 'Format gambar hanya boleh JPEG, PNG, atau JPG.',
        ]);

        $lastOrder = $pariwisata->images()->max('order') ?? -1;

        foreach ($request->file('images') as $index => $image) {
            $path = $image->store('pariwisata', 'public');

            PariwisataImage::create([
                'pariwisata_id' => $pariwisata->id,
                'image_path' => $path,
                'is_primary' => false,
                'order' => $lastOrder + $index + 1,
            ]);
        }

        return back()->with('success', 'Gambar berhasil diupload!');
    }

    public function deleteImage(Pariwisata $pariwisata, PariwisataImage $image)
    {
        $user = auth()->user();

        if (!$user->isSuperAdmin() && $user->pariwisata_id !== $pariwisata->id) {
            abort(403);
        }

        if ($image->pariwisata_id !== $pariwisata->id) {
            abort(404);
        }

        $image->delete();

        return back()->with('success', 'Gambar berhasil dihapus!');
    }

    public function setPrimaryImage(Request $request, Pariwisata $pariwisata)
    {
        $user = auth()->user();

        if (!$user->isSuperAdmin() && $user->pariwisata_id !== $pariwisata->id) {
            abort(403);
        }

        $imageId = $request->input('image_id');

        // Reset all images
        $pariwisata->images()->update(['is_primary' => false]);

        // Set new primary
        $pariwisata->images()->where('id', $imageId)->update(['is_primary' => true]);

        return back()->with('success', 'Gambar utama berhasil diubah!');
    }

    public function storeFacility(Request $request, Pariwisata $pariwisata)
    {
        $user = auth()->user();

        if (!$user->isSuperAdmin() && $user->pariwisata_id !== $pariwisata->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $facility = PariwisataFacility::create([
            'pariwisata_id' => $pariwisata->id,
            'name' => $request->name,
        ]);

        return response()->json([
            'message' => 'Fasilitas berhasil ditambahkan!',
            'facility' => $facility,
            'delete_url' => route('admin.pariwisata.facilities.delete', [$pariwisata, $facility])
        ]);
    }

    public function deleteFacility(Pariwisata $pariwisata, PariwisataFacility $facility)
    {
        $user = auth()->user();

        if (!$user->isSuperAdmin() && $user->pariwisata_id !== $pariwisata->id) {
            abort(403);
        }

        if ($facility->pariwisata_id !== $pariwisata->id) {
            abort(404);
        }

        $facility->delete();

        return back()->with('success', 'Fasilitas berhasil dihapus!');
    }
}
