<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    // 📘 Menampilkan daftar anggota
    public function indexMembers()
    {
        $members = User::whereHas('roles', fn($q) => $q->where('name', 'member'))
            ->orderBy('name')
            ->get();

        return view('admin.members.index-members', compact('members'));
    }

    // 👨‍💼 Menampilkan daftar petugas
    public function indexStaff()
    {
        $staffs = User::whereHas('roles', fn($q) => $q->where('name', 'petugas'))
            ->orderBy('name')
            ->get();

        return view('admin.staff.index', compact('staffs'));
    }

    // 🧍 Detail anggota
    public function show($id)
    {
        $member = User::findOrFail($id);
        $transactions = Transaction::where('user_id', $id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.members.show', compact('member', 'transactions'));
    }

    // ➕ Form tambah anggota
    public function create()
    {
        return view('admin.members.create');
    }

    // 💾 Simpan anggota baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
        ]);

        $user->assignRole('member');

        return redirect()->route('admin.members.index')
            ->with('success', 'Anggota baru berhasil ditambahkan.');
    }

    // ➕ Form tambah petugas
    public function createStaff()
    {
        return view('admin.staff.create');
    }

    // 💾 Simpan petugas baru
    public function storeStaff(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
        ]);

        $user->assignRole('petugas');

        return redirect()->route('admin.members.staff')
            ->with('success', 'Petugas baru berhasil ditambahkan.');
    }

    // 🔄 Ubah status aktif/nonaktif anggota
    public function toggleStatus($id)
    {
        $member = User::findOrFail($id);
        $member->status = !$member->status;
        $member->save();

        $statusText = $member->status ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->route('admin.members.index')->with('success', "Status anggota berhasil $statusText.");
    }

    // ❌ Hapus anggota
    public function destroy($id)
    {
        $member = User::findOrFail($id);

        if ($member->hasRole('member')) {
            $member->delete();
            return redirect()->route('admin.members.index')->with('success', 'Anggota berhasil dihapus.');
        }

        return redirect()->route('admin.members.index')->with('error', 'Hanya anggota yang bisa dihapus.');
    }
}
