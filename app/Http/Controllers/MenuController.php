<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    // LIST MENU
    public function index()
    {
        $menus = Menu::all();
        return view('admin.menu.index', compact('menus'));
    }

    // FORM TAMBAH MENU
    public function create()
    {
        return view('admin.menu.create');
    }

    // SIMPAN MENU BARU
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'  => 'required',
            'price' => 'required|numeric',
            'image' => 'nullable|image',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('menus', 'public');
        }

        Menu::create($data);

        return redirect('/admin/menu')->with('success', 'Menu berhasil ditambahkan');
    }

    // FORM EDIT MENU
    public function edit(Menu $menu)
    {
        return view('admin.menu.edit', compact('menu'));
    }

    // UPDATE MENU
    public function update(Request $request, Menu $menu)
    {
        $data = $request->validate([
            'name'  => 'required',
            'price' => 'required|numeric',
            'image' => 'nullable|image',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('menus', 'public');
        }

        $menu->update($data);

        return redirect('/admin/menu')->with('success', 'Menu berhasil diupdate');
    }

    // HAPUS MENU
    public function destroy(Menu $menu)
    {
        $menu->delete();
        return redirect('/admin/menu')->with('success', 'Menu berhasil dihapus');
    }
}
