<?php
// FILE: app/Http/Controllers/Admin/UserController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $query = User::query();

        if (request('role')) {
            $query->where('role', request('role'));
        }

        $users         = $query->latest()->paginate(15);
        $totalUsers    = User::count();
        $adminCount    = User::where('role', 'admin')->count();
        $customerCount = User::where('role', 'customer')->count();

        return view('admin.users.index', compact(
            'users', 'totalUsers', 'adminCount', 'customerCount'
        ));
    }

    public function show($id)
    {
        // Redirect ke index saja, tidak ada halaman detail
        return redirect()->route('admin.users.index');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                             ->with('error', 'Tidak bisa menghapus akun sendiri!');
        }

        if ($user->role === 'admin') {
            return redirect()->route('admin.users.index')
                             ->with('error', 'Tidak bisa menghapus akun admin!');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
                         ->with('success', 'User berhasil dihapus!');
    }
}