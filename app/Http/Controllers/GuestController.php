<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Menu;
use Illuminate\Support\Facades\DB;

class GuestController extends Controller
{
    // Menampilkan halaman Home (guest/home.blade.php)
    public function home()
    {
        $tables = DB::table('tables')->get();

        // Mengambil kategori dan menu beserta gambar-gambarnya
        $kategoris = Kategori::all();
        $menus = Menu::with(['kategori', 'images'])->get();

        return view('guest.home', compact('tables', 'kategoris', 'menus'));
    }

    // Menampilkan halaman Contact Us (guest/contact.blade.php)
    public function contact()
    {
        return view('guest.contact');
    }
}