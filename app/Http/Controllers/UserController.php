<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserController extends Controller
{
    // AKUN SENDIRI
    public function index()
    {
        return view('pages.user.akun', ['user' => Auth::user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = User::findOrFail(Auth::id());

        $request->validate([
            'name' => 'required',
            'password' => 'nullable|min:6|confirmed',
        ]);

        $user->name = $request->name;

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->back()->with('success', 'Akun berhasil diperbarui.');
    }

    // KELOLA USER ADMIN
    public function kelolaUser()
    {
        $users = User::all();

        $totalUser = User::count();
        $totalAdmin = User::where('role_id', 1)->count();
        $totalKasir = User::where('role_id', 2)->count();

        return view('pages.user.kelolauser', compact(
            'users',
            'totalUser',
            'totalAdmin',
            'totalKasir'
        ));
    }

    //Form tambah user
    public function create()
    {
        return view('pages.user.create');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'role_id' => 'required',
            'password' => 'nullable|min:6|confirmed'
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role_id = $request->role_id;

        // hanya update password jika diisi
        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('kelola.user')
            ->with('success', 'User berhasil diupdate');
    }

    //Simpan user
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role_id' => 'required'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
        ]);

        return redirect()->back()->with('success', 'User berhasil ditambahkan');
    }
    
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('pages.user.edit', compact('user'));
    }

    //Hapus user
    public function destroy($id)
    {
        User::destroy($id);
        return back()->with('success', 'User berhasil dihapus');
    }

    //Reset password
    public function resetPassword($id)
    {
        $user = User::findOrFail($id);

        $user->update([
            'password' => Hash::make('123456')
        ]);

        return back()->with('success', 'Password direset ke 123456');
    }
}