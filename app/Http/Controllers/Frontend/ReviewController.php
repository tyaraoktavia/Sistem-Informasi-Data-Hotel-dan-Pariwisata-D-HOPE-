<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\Pariwisata;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function storeHotel(Request $request, $slug)
    {
        // validasi
        $request->validate([
            'name' => 'required|max:255',
            'phone' => 'required|max:20',
            'rating_pelayanan' => 'required|integer|min:1|max:5',
            'rating_fasilitas' => 'required|integer|min:1|max:5',
            'rating_aksesibilitas' => 'required|integer|min:1|max:5',
            'rating_kebersihan' => 'required|integer|min:1|max:5',
            'rating_keamanan' => 'required|integer|min:1|max:5',
            'feedback_type' => 'required',
            'message' => 'nullable|string',
        ]);
    
        // cari hotel berdasarkan SLUG (bukan id)
        $hotel = Hotel::where('slug', $slug)->firstOrFail();
    
        // simpan review
        Review::create([
            'reviewable_type' => 'hotel',
            'reviewable_id' => $hotel->id,
        
            'name' => $request->name,
            'phone' => $request->phone,
            'rating_pelayanan' => $request->rating_pelayanan,
            'rating_fasilitas' => $request->rating_fasilitas,
            'rating_aksesibilitas' => $request->rating_aksesibilitas,
            'rating_kebersihan' => $request->rating_kebersihan,
            'rating_keamanan' => $request->rating_keamanan,
            'feedback_type' => $request->feedback_type,
            'message' => $request->message,
            'is_approved' => true,
        ]);
    
        return back()->with('success', 'Review berhasil dikirim!');
    }



    // ==========================================================
    // METHOD TAMBAHAN — REVIEW WISATA (STRUKTUR IDENTIK)
    // ==========================================================
    public function storeWisata(Request $request, $slug)
    {
        // validasi (SAMA persis)
        $request->validate([
            'name' => 'required|max:255',
            'phone' => 'required|max:20',
            'rating_pelayanan' => 'required|integer|min:1|max:5',
            'rating_fasilitas' => 'required|integer|min:1|max:5',
            'rating_aksesibilitas' => 'required|integer|min:1|max:5',
            'rating_kebersihan' => 'required|integer|min:1|max:5',
            'rating_keamanan' => 'required|integer|min:1|max:5',
            'feedback_type' => 'required',
            'message' => 'nullable|string',
        ]);

        // cari pariwisata berdasarkan slug
        $pariwisata = Pariwisata::where('slug', $slug)->firstOrFail();

        // simpan review sama seperti hotel
        Review::create([
            'reviewable_type' => 'pariwisata', // <= beda disini
            'reviewable_id' => $pariwisata->id,

            'name' => $request->name,
            'phone' => $request->phone,
            'rating_pelayanan' => $request->rating_pelayanan,
            'rating_fasilitas' => $request->rating_fasilitas,
            'rating_aksesibilitas' => $request->rating_aksesibilitas,
            'rating_kebersihan' => $request->rating_kebersihan,
            'rating_keamanan' => $request->rating_keamanan,
            'feedback_type' => $request->feedback_type,
            'message' => $request->message,
            'is_approved' => true,
        ]);

        return back()->with('success', 'Review berhasil dikirim!');
    }
}
