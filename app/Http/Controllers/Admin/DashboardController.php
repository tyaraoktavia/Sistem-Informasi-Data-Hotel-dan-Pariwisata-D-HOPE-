<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\Pariwisata;
use App\Models\User;
use App\Models\Review;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $data = [
            'total_hotels' => 0,
            'total_pariwisata' => 0,
            'total_users' => 0,
            'total_reviews' => 0,
            'recent_reviews' => collect([]),
        ];

        if ($user->isSuperAdmin()) {
            $data['total_hotels'] = Hotel::count();
            $data['total_pariwisata'] = Pariwisata::count();
            $data['total_users'] = User::where('role', '!=', 'super_admin')->count();
            $data['total_reviews'] = Review::count();
            $data['recent_reviews'] = Review::with('reviewable')
                ->latest()
                ->take(10)
                ->get();
        } elseif ($user->isHotelAdmin()) {
            $hotel = $user->hotel;
            $data['hotel'] = $hotel;
            $data['total_reviews'] = $hotel ? $hotel->reviews()->count() : 0;
            $data['average_rating'] = $hotel ? $hotel->average_rating : 0;
            $data['recent_reviews'] = $hotel
                ? $hotel->reviews()->latest()->take(10)->get()
                : collect([]);
        } elseif ($user->isPariwisataAdmin()) {
            $pariwisata = $user->pariwisata;
            $data['pariwisata'] = $pariwisata;
            $data['total_reviews'] = $pariwisata ? $pariwisata->reviews()->count() : 0;
            $data['average_rating'] = $pariwisata ? $pariwisata->average_rating : 0;
            $data['recent_reviews'] = $pariwisata
                ? $pariwisata->reviews()->latest()->take(10)->get()
                : collect([]);
        }

        return view('admin.dashboard', $data);
    }
}



