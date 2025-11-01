<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sport;

class PageController extends Controller
{
    /**
     * Menampilkan halaman product
     */
    public function product()
    {
        $sports = Sport::all();
        return view('pages.product', compact('sports'));
    }

    /**
     * Menampilkan halaman about
     */
    public function about()
    {
        return view('pages.about');
    }
}