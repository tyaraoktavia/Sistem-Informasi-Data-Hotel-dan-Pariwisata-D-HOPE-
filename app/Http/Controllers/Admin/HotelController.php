<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\HotelImage;
use App\Models\HotelRoomType;
use App\Models\HotelGeneralFacility;
use App\Models\HotelRoomFacility;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class HotelController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isSuperAdmin()) {
            $hotels = Hotel::with(['images', 'creator'])
                ->withCount('reviews')
                ->latest()
                ->paginate(10);
        } else {
            $hotels = Hotel::where('id', $user->hotel_id)
                ->with(['images'])
                ->withCount('reviews')
                ->latest()
                ->paginate(10);
        }

        return view('admin.hotels.index', compact('hotels'));
    }

    public function create()
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Hanya Super Admin yang dapat menambah hotel.');
        }

        return view('admin.hotels.create');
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
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:1024',

            // Perbaikan validasi array
            'room_types' => 'nullable|array',
            'room_types.*.name' => 'required|string|max:255',
            'room_types.*.description' => 'nullable|string',
            'room_types.*.price' => 'required|numeric|min:0',

            // Ubah validasi fasilitas agar menerima array string
            'general_facilities' => 'nullable|array',
            'general_facilities.*' => 'nullable|string',
            'room_facilities' => 'nullable|array',
            'room_facilities.*' => 'nullable|string',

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
            $hotel = Hotel::create([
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
                'created_by' => auth()->id(),
            ]);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $image) {
                    $path = $image->store('hotels', 'public');
                    HotelImage::create([
                        'hotel_id' => $hotel->id,
                        'image_path' => $path,
                        'is_primary' => $index === 0,
                        'order' => $index,
                    ]);
                }
            }

            if ($request->has('room_types')) {
                foreach ($request->room_types as $roomType) {
                    if (!empty($roomType['name'])) {
                        HotelRoomType::create([
                            'hotel_id' => $hotel->id,
                            'name' => $roomType['name'],
                            'description' => $roomType['description'] ?? null,
                            'price' => $roomType['price'] ?? 0,
                        ]);
                    }
                }
            }

            // === PERBAIKAN LOGIC FASILITAS DISINI ===
            // Kita gunakan $request->input() langsung untuk memastikan data mentah terbaca
            // bukan hanya dari variabel $validated yang kadang ter-filter.

            if ($request->has('general_facilities')) {
                foreach ($request->input('general_facilities') as $facilityName) {
                    if (!is_null($facilityName) && trim($facilityName) !== '') {
                        HotelGeneralFacility::create([
                            'hotel_id' => $hotel->id,
                            'name' => trim($facilityName),
                        ]);
                    }
                }
            }

            if ($request->has('room_facilities')) {
                foreach ($request->input('room_facilities') as $facilityName) {
                    if (!is_null($facilityName) && trim($facilityName) !== '') {
                        HotelRoomFacility::create([
                            'hotel_id' => $hotel->id,
                            'name' => trim($facilityName),
                        ]);
                    }
                }
            }
            // =========================================

            if ($request->create_admin) {
                User::create([
                    'username' => $validated['admin_username'],
                    'name' => $validated['admin_name'],
                    'email' => $validated['admin_email'],
                    'password' => Hash::make($validated['admin_password']),
                    'phone' => $validated['admin_phone'] ?? null,
                    'role' => 'hotel_admin',
                    'hotel_id' => $hotel->id,
                ]);
            }

            DB::commit();
            return redirect()->route('admin.hotels.index')
                ->with('success', 'Hotel berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->withErrors(['error' => 'Gagal menambah hotel: ' . $e->getMessage()]);
        }
    }

    public function show(Hotel $hotel)
    {
        $user = auth()->user();

        if (!$user->isSuperAdmin() && $user->hotel_id !== $hotel->id) {
            abort(403);
        }

        $hotel->load([
            'images',
            'roomTypes',
            'generalFacilities',
            'roomFacilities',
            'reviews' => function ($query) {
                $query->with('user')->latest()->take(10);
            },
            'creator'
        ]);

        return view('admin.hotels.show', compact('hotel'));
    }

    public function edit(Hotel $hotel)
    {
        $user = auth()->user();

        if (!$user->isSuperAdmin() && $user->hotel_id !== $hotel->id) {
            abort(403);
        }

        $hotel->load(['images', 'roomTypes', 'generalFacilities', 'roomFacilities']);

        return view('admin.hotels.edit', compact('hotel'));
    }

    public function update(Request $request, Hotel $hotel)
    {
        $user = auth()->user();

        if (!$user->isSuperAdmin() && $user->hotel_id !== $hotel->id) {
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
            'is_active' => 'boolean',
        ]);

        $hotel->update($validated);

        return redirect()->route('admin.hotels.edit', $hotel)
            ->with('success', 'Hotel berhasil diupdate!');
    }

    public function destroy(Hotel $hotel)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403);
        }

        $hotel->delete();

        return redirect()->route('admin.hotels.index')
            ->with('success', 'Hotel berhasil dihapus!');
    }

    public function uploadImages(Request $request, Hotel $hotel)
    {
        $user = auth()->user();

        if (!$user->isSuperAdmin() && $user->hotel_id !== $hotel->id) {
            abort(403);
        }

        $request->validate([
            'images.*' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'images.*.required' => 'Minimal satu gambar harus diupload.',
            'images.*.image' => 'File harus berupa gambar.',
            'images.*.max' => 'Ukuran gambar maksimal 1 MB.',
            'images.*.mimes' => 'Format gambar hanya boleh JPEG, PNG, atau JPG.',
        ]);

        $lastOrder = $hotel->images()->max('order') ?? -1;

        foreach ($request->file('images') as $index => $image) {
            $path = $image->store('hotels', 'public');

            HotelImage::create([
                'hotel_id' => $hotel->id,
                'image_path' => $path,
                'is_primary' => false,
                'order' => $lastOrder + $index + 1,
            ]);
        }

        return back()->with('success', 'Gambar berhasil diupload!');
    }

    public function deleteImage(Hotel $hotel, HotelImage $image)
    {
        $user = auth()->user();

        if (!$user->isSuperAdmin() && $user->hotel_id !== $hotel->id) {
            abort(403);
        }

        if ($image->hotel_id !== $hotel->id) {
            abort(404);
        }

        $image->delete();

        return back()->with('success', 'Gambar berhasil dihapus!');
    }

    public function setPrimaryImage(Request $request, Hotel $hotel)
    {
        $user = auth()->user();

        if (!$user->isSuperAdmin() && $user->hotel_id !== $hotel->id) {
            abort(403);
        }

        $imageId = $request->input('image_id');

        $hotel->images()->update(['is_primary' => false]);
        $hotel->images()->where('id', $imageId)->update(['is_primary' => true]);

        return back()->with('success', 'Gambar utama berhasil diubah!');
    }

    public function storeRoomType(Request $request, Hotel $hotel)
    {
        $user = auth()->user();
        if (!$user->isSuperAdmin() && $user->hotel_id !== $hotel->id) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
        ]);

        HotelRoomType::create([
            'hotel_id' => $hotel->id,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
        ]);

        return back()->with('success', 'Tipe kamar berhasil ditambahkan!');
    }

    public function deleteRoomType(Hotel $hotel, HotelRoomType $roomType)
    {
        $user = auth()->user();
        if (!$user->isSuperAdmin() && $user->hotel_id !== $hotel->id) {
            abort(403);
        }

        if ($roomType->hotel_id !== $hotel->id) {
            abort(404);
        }

        $roomType->delete();

        return back()->with('success', 'Tipe kamar berhasil dihapus!');
    }

    public function deleteGeneralFacility(Hotel $hotel, HotelGeneralFacility $facility)
    {
        $user = auth()->user();
        if (!$user->isSuperAdmin() && $user->hotel_id !== $hotel->id) {
            abort(403);
        }

        if ($facility->hotel_id !== $hotel->id) {
            abort(404);
        }

        $facility->delete();

        return back()->with('success', 'Fasilitas umum berhasil dihapus!');
    }

    public function deleteRoomFacility(Hotel $hotel, HotelRoomFacility $facility)
    {
        $user = auth()->user();
        if (!$user->isSuperAdmin() && $user->hotel_id !== $hotel->id) {
            abort(403);
        }

        if ($facility->hotel_id !== $hotel->id) {
            abort(404);
        }

        $facility->delete();

        return back()->with('success', 'Fasilitas kamar berhasil dihapus!');
    }

    public function storeGeneralFacility(Request $request, Hotel $hotel)
    {
        $user = auth()->user();
        if (!$user->isSuperAdmin() && $user->hotel_id !== $hotel->id) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        HotelGeneralFacility::create([
            'hotel_id' => $hotel->id,
            'name' => $validated['name'],
        ]);

        return back()->with('success', 'Fasilitas umum berhasil ditambahkan!');
    }

    public function storeRoomFacility(Request $request, Hotel $hotel)
    {
        $user = auth()->user();
        if (!$user->isSuperAdmin() && $user->hotel_id !== $hotel->id) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        HotelRoomFacility::create([
            'hotel_id' => $hotel->id,
            'name' => $validated['name'],
        ]);

        return back()->with('success', 'Fasilitas kamar berhasil ditambahkan!');
    }
}
