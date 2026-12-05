<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Menu;
use App\Models\MenuImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil data dari tabel 'menu' beserta relasi kategori dan gambar-gambarnya
        $menu = Menu::with(['kategori', 'images'])->get();

        return view('admin.menu.index', compact('menu'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Mengambil semua data kategori untuk pilihan dropdown di form
        $kategori = Kategori::all();

        return view('admin.menu.create', compact('kategori'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validasi input (termasuk multiple file gambar[])
        $request->validate([
            'kategori_id' => 'required|exists:kategori,kategori_id',
            'nama_menu'   => 'required|string|max:255',
            'harga'       => 'required|numeric',
            'deskripsi'   => 'nullable|string',
            'gambar'      => 'nullable|array',
            'gambar.*'    => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // 2. Simpan data menu terlebih dahulu
        $menu = Menu::create([
            'kategori_id' => $request->kategori_id,
            'nama_menu'   => $request->nama_menu,
            'harga'       => $request->harga,
            'deskripsi'   => $request->deskripsi,
            'foto'        => null,
        ]);

        // 3. Loop semua file gambar jika ada yang diupload
        if ($request->hasFile('gambar')) {
            foreach ($request->file('gambar') as $file) {
                if ($file->isValid()) {
                    $path = $file->store('menu', 'public');

                    MenuImage::create([
                        'menu_id' => $menu->id,
                        'gambar'  => $path,
                    ]);
                }
            }

            // Opsional: isi kolom 'foto' dengan gambar pertama agar tetap kompatibel jika ada halaman lain yang memakai $menu->foto
            $firstImage = $menu->images()->first();
            if ($firstImage) {
                $menu->update(['foto' => $firstImage->gambar]);
            }
        }

        return redirect()->route('menu.index')->with('success', 'Menu berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $menu = Menu::with('images')->findOrFail($id);
        $kategori = Kategori::all();

        return view('admin.menu.edit', compact('menu', 'kategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        // Validasi input
        $request->validate([
            'kategori_id' => 'required|exists:kategori,kategori_id',
            'nama_menu'   => 'required|string|max:255',
            'harga'       => 'required|numeric',
            'deskripsi'   => 'nullable|string',
            'gambar'      => 'nullable|array',
            'gambar.*'    => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Update field menu
        $menu->kategori_id = $request->kategori_id;
        $menu->nama_menu   = $request->nama_menu;
        $menu->harga       = $request->harga;
        $menu->deskripsi   = $request->deskripsi;
        $menu->save();

        // Tambahkan gambar-gambar baru jika ada yang diupload
        if ($request->hasFile('gambar')) {
            foreach ($request->file('gambar') as $file) {
                if ($file->isValid()) {
                    $path = $file->store('menu', 'public');

                    MenuImage::create([
                        'menu_id' => $menu->id,
                        'gambar'  => $path,
                    ]);
                }
            }

            // Jika sebelumnya belum punya $menu->foto, isi dari gambar pertama
            if (! $menu->foto) {
                $firstImage = $menu->images()->first();
                if ($firstImage) {
                    $menu->update(['foto' => $firstImage->gambar]);
                }
            }
        }

        return redirect()->route('menu.index')->with('success', 'Menu berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $menu = Menu::with('images')->findOrFail($id);

        if ($menu->foto && Storage::disk('public')->exists($menu->foto)) {
            Storage::disk('public')->delete($menu->foto);
        }

        foreach ($menu->images as $img) {
            if ($img->gambar && Storage::disk('public')->exists($img->gambar)) {
                Storage::disk('public')->delete($img->gambar);
            }
            $img->delete();
        }

        $menu->delete();

        return redirect()->route('menu.index')->with('success', 'Menu berhasil dihapus!');
    }

    /**
     * Remove an individual image from menu gallery.
     */
    public function destroyImage($imageId)
    {
        $image = MenuImage::findOrFail($imageId);
        $menu = Menu::with('images')->findOrFail($image->menu_id);

        $deletedPath = $image->gambar;

        if ($deletedPath && Storage::disk('public')->exists($deletedPath)) {
            Storage::disk('public')->delete($deletedPath);
        }

        $image->delete();

        // Jika foto utama ($menu->foto) ikut terhapus, alihkan ke gambar tersisa atau null
        if ($menu->foto === $deletedPath) {
            $nextImage = $menu->images()->first();
            $menu->update([
                'foto' => $nextImage ? $nextImage->gambar : null,
            ]);
        }

        return back()->with('success', 'Foto menu berhasil dihapus!');
    }

    /**
     * Remove legacy/main photo stored directly in menu.foto.
     */
    public function destroyMainPhoto($menuId)
    {
        $menu = Menu::with('images')->findOrFail($menuId);
        $mainPhotoPath = $menu->foto;

        if ($mainPhotoPath) {
            $usedInGallery = $menu->images->contains('gambar', $mainPhotoPath);

            // Hapus file di storage hanya jika tidak dipakai juga oleh entri di menu_images
            if (! $usedInGallery && Storage::disk('public')->exists($mainPhotoPath)) {
                Storage::disk('public')->delete($mainPhotoPath);
            }

            $nextImage = $menu->images()->first();
            $menu->update([
                'foto' => $nextImage ? $nextImage->gambar : null,
            ]);
        }

        return back()->with('success', 'Foto utama menu berhasil dihapus!');
    }
}