<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Pariwisata;
use Illuminate\Http\Request;

class WisataFrontendController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $query = Pariwisata::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('address', 'like', "%$search%");
            });
        }

        // $pariwisatas = $query->paginate(8)->withQueryString();

            // load reviews untuk rating
    $pariwisatas = $query->with(['reviews' => function($q){
        $q->where('reviewable_type', 'pariwisata')->where('is_approved', true);
    }])->paginate(8)->appends($request->query());

        if ($request->ajax()) {
            return view('frontend.wisata.partials.list', [
                'pariwisatas' => $pariwisatas,
                'total' => Pariwisata::count()
            ]);
        }

        return view('frontend.wisata.index', [
            'pariwisatas' => $pariwisatas,
            'total' => Pariwisata::count()
        ]);
    }

    public function show($slug)
    {
        $pariwisata = Pariwisata::with(['images', 'facilities', 'reviews'])
            ->where('slug', $slug)
            ->firstOrFail();
    
        // Ambil review paginasi
        $reviews = $pariwisata->reviews()
            ->where('is_approved', true)
            ->orderBy('created_at', 'desc')
            ->paginate(6);
    
        // Hitung rata-rata rating
        $avg = round(
            (
                $pariwisata->reviews->avg('rating_pelayanan') +
                $pariwisata->reviews->avg('rating_fasilitas') +
                $pariwisata->reviews->avg('rating_aksesibilitas') +
                $pariwisata->reviews->avg('rating_kebersihan') +
                $pariwisata->reviews->avg('rating_keamanan')
            ) / 5, 1
        );
    
        return view('frontend.wisata.show', compact('pariwisata', 'reviews', 'avg'));
    }
    
}
