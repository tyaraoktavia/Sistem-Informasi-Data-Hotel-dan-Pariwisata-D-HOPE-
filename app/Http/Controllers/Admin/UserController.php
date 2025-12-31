<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Hotel;
use App\Models\Pariwisata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // Tampilkan daftar user (hanya super admin)
    public function index()
    {
        $users = User::with(['hotel', 'pariwisata'])->latest()->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    // Form tambah user
    public function create()
    {
        $hotels = Hotel::where('is_active', true)->get();
        $pariwisatas = Pariwisata::where('is_active', true)->get();
        return view('admin.users.create', compact('hotels', 'pariwisatas'));
    }

    // Simpan user baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:255|unique:users',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:super_admin,hotel_admin,pariwisata_admin',
            'hotel_id' => 'nullable|exists:hotels,id',
            'pariwisata_id' => 'nullable|exists:pariwisatas,id',
        ]);

        // Validasi: hotel_admin harus punya hotel_id
        if ($validated['role'] === 'hotel_admin' && empty($validated['hotel_id'])) {
            return back()->withErrors(['hotel_id' => 'Hotel Admin harus dipilih hotelnya.']);
        }

        // Validasi: pariwisata_admin harus punya pariwisata_id
        if ($validated['role'] === 'pariwisata_admin' && empty($validated['pariwisata_id'])) {
            return back()->withErrors(['pariwisata_id' => 'Pariwisata Admin harus dipilih pariwisatanya.']);
        }

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil ditambahkan!');
    }

    // Form edit user
    public function edit(User $user)
    {
        $hotels = Hotel::where('is_active', true)->get();
        $pariwisatas = Pariwisata::where('is_active', true)->get();
        return view('admin.users.edit', compact('user', 'hotels', 'pariwisatas'));
    }

    // Update user
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:super_admin,hotel_admin,pariwisata_admin',
            'hotel_id' => 'nullable|exists:hotels,id',
            'pariwisata_id' => 'nullable|exists:pariwisatas,id',
            'is_active' => 'boolean',
        ]);

        // Username tidak bisa diubah
        // Password hanya diubah jika diisi
        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8|confirmed']);
            $validated['password'] = Hash::make($request->password);
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil diupdate!');
    }

    // Hapus user
    public function destroy(User $user)
    {
        // Tidak bisa hapus diri sendiri
        if ($user->id === auth()->id()) {
            return back()->withErrors(['error' => 'Tidak dapat menghapus akun sendiri.']);
        }

        $user->delete();
        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil dihapus!');
    }

    // Profile user (untuk semua role)
    public function profile()
    {
        $user = auth()->user();
        return view('admin.profile.edit', compact('user'));
    }

    // Update password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = auth()->user();

        // Cek password lama
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama tidak sesuai.']);
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return back()->with('success', 'Password berhasil diubah!');
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255', // Nama
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)], // Email
            'phone' => 'nullable|string|max:20', // HP
        ]);
        
        // Username tidak dimasukkan di sini, jadi tidak akan berubah.

        $user->update($validated);

        return back()->with('success', 'Profile berhasil diupdate!');
    }
}