<?php
// FILE: app/Http/Controllers/Admin/BannerController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::orderBy('urutan')->get();
        return view('admin.banners.index', compact('banners'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
            'title' => 'nullable|string|max:100',
        ]);

        $path = $request->file('image')->store('banners', 'public');
        $urutan = Banner::max('urutan') + 1;

        Banner::create([
            'title'     => $request->title,
            'image'     => $path,
            'urutan'    => $urutan,
            'is_active' => true,
        ]);

        return back()->with('success', 'Banner berhasil ditambahkan!');
    }

    public function toggleActive(Banner $banner)
    {
        $banner->update(['is_active' => !$banner->is_active]);
        $status = $banner->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Banner berhasil $status.");
    }

    public function moveUp(Banner $banner)
    {
        $prev = Banner::where('urutan', '<', $banner->urutan)->orderByDesc('urutan')->first();
        if ($prev) {
            [$banner->urutan, $prev->urutan] = [$prev->urutan, $banner->urutan];
            $banner->save();
            $prev->save();
        }
        return back()->with('success', 'Urutan diperbarui.');
    }

    public function moveDown(Banner $banner)
    {
        $next = Banner::where('urutan', '>', $banner->urutan)->orderBy('urutan')->first();
        if ($next) {
            [$banner->urutan, $next->urutan] = [$next->urutan, $banner->urutan];
            $banner->save();
            $next->save();
        }
        return back()->with('success', 'Urutan diperbarui.');
    }

    public function destroy(Banner $banner)
    {
        Storage::disk('public')->delete($banner->image);
        $banner->delete();
        return back()->with('success', 'Banner berhasil dihapus!');
    }
}