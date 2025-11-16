<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    /**
     * 🔍 Tampilkan daftar semua petugas
     */
    public function index()
    {
        $staffs = User::role('petugas')->orderBy('name')->get();
        return view('admin.staff.index', compact('staffs'));
    }

    /**
     * 🧍‍♂️ Form tambah petugas baru
     */
    public function create()
    {
        return view('admin.staff.create');
    }

    /**
     * 💾 Simpan petugas baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users',
            'password'  => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $user->assignRole('petugas');

        return redirect()->route('admin.staff.index')
            ->with('success', 'Petugas baru berhasil ditambahkan!');
    }

    /**
     * 👁️ Lihat detail petugas
     */
    public function show($id)
    {
        $staff = User::findOrFail($id);

        if (! $staff->hasRole('petugas')) {
            return redirect()->route('admin.staff.index')->with('error', 'User ini bukan petugas.');
        }

        return view('admin.staff.show', compact('staff'));
    }

    /**
     * 🗑️ Hapus petugas
     */
    public function destroy($id)
    {
        $staff = User::findOrFail($id);

        if ($staff->hasRole('petugas')) {
            $staff->delete();
            return redirect()->route('admin.staff.index')->with('success', 'Petugas berhasil dihapus.');
        }

        return redirect()->route('admin.staff.index')->with('error', 'User ini bukan petugas.');
    }
}
