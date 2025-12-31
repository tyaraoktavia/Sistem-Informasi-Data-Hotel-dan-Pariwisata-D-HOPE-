<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ContactController extends Controller
{
    /**
     * Menampilkan halaman informasi pariwisata dengan data dummy.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {

        $contactInfo = [
            'address' => 'Jalan Letjend Jl. MT Haryono No.74, Saditan, Brebes',
            'telp_faks' => '(0283) 671168',
            'email' => 'bps3329@bps.go.id',
            'whatsapp' => '081234567890',
        ];

        $socialMedia = [
            ['name' => 'Website Resmi', 'handle' => 'brebeskab.bps.go.id', 'url' => 'https://brebeskab.bps.go.id', 'icon_class' => 'fas fa-globe'],
            ['name' => 'Instagram', 'handle' => '@bps_brebes', 'url' => 'https://instagram.com/bps_brebes', 'icon_class' => 'fab fa-instagram'],
            ['name' => 'YouTube', 'handle' => 'BPSBrebes tv', 'url' => 'https://youtube.com/@bpsbrebestv2308', 'icon_class' => 'fab fa-youtube'],
            ['name' => 'Facebook', 'handle' => 'Bps Kabupaten Brebes', 'url' => 'https://facebook.com/bpskabupatenbrebes', 'icon_class' => 'fab fa-facebook-f'],
            ['name' => 'TikTok', 'handle' => '@bpsbrebes', 'url' => 'https://tiktok.com/@bpsbrebes', 'icon_class' => 'fab fa-tiktok'],
            ['name' => 'Twitter', 'handle' => '@bpskabbrebes', 'url' => 'https://twitter.com/bpskabbrebes', 'icon_class' => 'fab fa-twitter'],
        ];

        // Kategori penilaian
        $ratingCategories = [
            'Pelayanan',
            'Fasilitas',
            'Aksesibilitas',
            'Kebersihan',
            'Keamanan',
        ];

        return view('frontend.contact', compact('contactInfo', 'socialMedia', 'ratingCategories'));
    }
}
