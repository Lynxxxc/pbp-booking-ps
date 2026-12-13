<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminMenuController extends Controller
{
    public function index(Request $request)
    {
        // Filter kategori: ?kategori=food | ?kategori=drink | (kosong = semua)
        $kategori = $request->query('kategori');
        if (!in_array($kategori, ['food', 'drink'], true)) {
            $kategori = null;
        }

        $query = Menu::orderBy('name');
        if ($kategori) {
            $query->where('category', $kategori);
        }

        return view('admin.menu.index', [
            'menus' => $query->get(),
            'kategori' => $kategori,
            'jumlah' => [
                'semua' => Menu::count(),
                'food' => Menu::where('category', 'food')->count(),
                'drink' => Menu::where('category', 'drink')->count(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'category' => ['required', 'in:food,drink'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:500'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaFile = Str::slug($data['name']) . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/menu'), $namaFile);
            $data['gambar'] = 'images/menu/' . $namaFile;
        } else {
            unset($data['gambar']);
        }

        $data['stock'] = $data['stock'] ?? 0;
        $data['is_available'] = true;

        $menu = Menu::create($data);

        return redirect()
            ->route('admin.menu.index')
            ->with('success', 'Menu "' . $menu->name . '" berhasil ditambahkan.');
    }

    public function destroy(Menu $menu)
    {
        $nama = $menu->name;
        $menu->delete();

        return redirect()
            ->route('admin.menu.index')
            ->with('success', 'Menu "' . $nama . '" berhasil dihapus.');
    }

    public function edit(Menu $menu)
    {
        return view('admin.menu.edit', [
            'menu' => $menu,
        ]);
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'category' => ['required', 'in:food,drink'],
            'price' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:500'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaFile = Str::slug($data['name']) . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/menu'), $namaFile);
            $data['gambar'] = 'images/menu/' . $namaFile;
        } else {
            unset($data['gambar']);
        }

        $menu->update($data);

        return redirect()
            ->route('admin.menu.index')
            ->with('success', 'Menu "' . $menu->name . '" berhasil diperbarui.');
    }
}