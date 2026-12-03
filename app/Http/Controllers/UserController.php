<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use App\Models\User;
use App\Models\Role;

class UserController extends Controller
{
    // READ: Menampilkan Data User

    public function index()
    {
        $config = [
            'title' => 'Data User',
            'columns' => [
                'nama_user' => 'Username',
                'nama_role' => 'Role',
            ],
        ];

        // Mengambil data dari VIEW menggunakan Eloquent
        $rows = User::from('v_user')
            ->select(
                'iduser',
                'idrole',
                'nama_user',
                'nama_role'
            )
            ->orderBy('nama_user')
            ->get();

        // Mengambil daftar role menggunakan Eloquent
        $roles = Role::orderBy('nama_role')
            ->get();

        $master = 'user';

        return view('master.index', compact(
            'config',
            'rows',
            'master',
            'roles'
        ));
    }


    // CREATE

    public function create()
    {
        return redirect()->route('user.index');
    }


    // STORE: Menyimpan Data User

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:45|unique:user,username',
            'password' => 'required|string|min:6|max:100',
            'idrole' => 'required|exists:role,idrole',
        ]);

        // Menggunakan SHA-256 agar sesuai
        // dengan data user yang dibuat melalui SHA2() di SQL

        $validated['password'] = hash(
            'sha256',
            $validated['password']
        );

        User::create($validated);

        return redirect()->route('user.index')
            ->with('success', 'User berhasil ditambahkan.');
    }


    // EDIT

    public function edit($iduser)
    {
        return redirect()->route('user.index');
    }


    // UPDATE: Memperbarui Data User

    public function update(Request $request, $iduser)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:45|unique:user,username,' . $iduser . ',iduser',
            'password' => 'nullable|string|min:6|max:100',
            'idrole' => 'required|exists:role,idrole',
        ]);

        $user = User::find($iduser);

        if (!$user) {
            return redirect()->route('user.index')
                ->with('error', 'Data user tidak ditemukan.');
        }

        // Password tidak diubah jika dikosongkan
        if (!empty($validated['password'])) {

            $validated['password'] = hash(
                'sha256',
                $validated['password']
            );

        } else {

            unset($validated['password']);

        }

        $user->update($validated);

        return redirect()->route('user.index')
            ->with('success', 'Data user berhasil diperbarui.');
    }


    // DELETE: Menghapus Data User

    public function destroy($iduser)
    {
        try {

            $user = User::find($iduser);

            if (!$user) {
                return redirect()->route('user.index')
                    ->with('error', 'Data user tidak ditemukan.');
            }

            $user->delete();

            return redirect()->route('user.index')
                ->with('success', 'User berhasil dihapus.');

        } catch (QueryException $e) {

            return redirect()->route('user.index')
                ->with('error',
                    'User tidak dapat dihapus karena masih digunakan dalam transaksi.'
                );
        }
    }
}
