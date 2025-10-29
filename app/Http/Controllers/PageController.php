<?php

namespace App\Http\Controllers;

use App\Models\Portfolio; // (Kita akan pakai ini nanti)
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function beranda()
    {
        // Nanti kita bisa kirim data portofolio terbaru ke sini
        // $portfolios = Portfolio::latest()->take(4)->get();
        // return view('beranda', compact('portfolios'));

        return view('beranda');
    }

    public function portofolio()
    {
        // $portfolios = Portfolio::all();
        // return view('portofolio', compact('portfolios'));

        return view('portofolio');
    }

    public function tentangKami()
    {
        return view('tentang-kami');
    }

    public function kontak()
    {
        return view('kontak');
    }
}