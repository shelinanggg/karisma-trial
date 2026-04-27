<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pegawai;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    public function index()
    {
        $users = User::with('pegawai')->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $pegawaiList = Pegawai::whereDoesntHave('user')->orderBy('nama')->get();
        return view('admin.users.create', compact('pegawaiList'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users',
            'password'   => 'required|min:8|confirmed',
            'role'       => 'required|in:pegawai,pimpinan,admin',
            'pegawai_id' => 'nullable|exists:pegawais,id',
            'is_active'  => 'boolean',
        ]);

        $data['password']  = Hash::make($data['password']);
        $data['is_active'] = $request->boolean('is_active', true);

        User::create($data);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil dibuat.');
    }

    public function show(User $user)
    {
        $user->load('pegawai');
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $pegawaiList = Pegawai::whereDoesntHave('user')
            ->orWhere('id', $user->pegawai_id)
            ->orderBy('nama')->get();
        return view('admin.users.edit', compact('user', 'pegawaiList'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => "required|email|unique:users,email,{$user->id}",
            'role'       => 'required|in:pegawai,pimpinan,admin',
            'pegawai_id' => 'nullable|exists:pegawais,id',
            'is_active'  => 'boolean',
        ]);

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:8|confirmed']);
            $data['password'] = Hash::make($request->password);
        }

        $data['is_active'] = $request->boolean('is_active');
        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        abort_if($user->id === auth()->id(), 403, 'Tidak dapat menghapus akun sendiri.');
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User dihapus.');
    }

    public function auditLog()
    {
        $logs = AuditLog::with('user')->latest()->paginate(30);
        return view('admin.audit-log', compact('logs'));
    }
}
