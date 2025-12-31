<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use Illuminate\Http\Request;

class HotelFrontendController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $hotels = Hotel::where('is_active', true)
            ->when($search, function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            })
            ->with([
                'images',
                'generalFacilities',
                'reviews' => function ($q) {
                    $q->where('is_approved', true);
                }
            ])
            ->paginate(8);

        if ($request->ajax()) {
            return view('frontend.hotel.partials.hotel_list', compact('hotels'))->render();
        }

        return view('frontend.hotel.index', compact('hotels'));
    }

    public function show($slug)
    {
        $hotel = Hotel::where('slug', $slug)
            ->with([
                'images',
                'roomTypes',
                'generalFacilities',
                'roomFacilities',
                'reviews' => function ($q) {
                    $q->where('is_approved', true);
                }
            ])
            ->firstOrFail();

        $reviews = $hotel->reviews()
            ->where('is_approved', true)
            ->latest()
            ->paginate(5);

        return view('frontend.hotel.show', compact('hotel', 'reviews'));
    }
}
