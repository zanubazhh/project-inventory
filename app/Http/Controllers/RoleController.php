<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use App\Models\Role;

class RoleController extends Controller
{
    // READ: Menampilkan Data Role

    public function index()
    {
        $config = [
            'title' => 'Data Role',
            'columns' => [
                'nama_role' => 'Nama Role',
            ],
        ];

        // Mengambil data dari VIEW menggunakan Eloquent
        $rows = Role::from('v_role')
            ->select('idrole', 'nama_role')
            ->orderBy('nama_role')
            ->get();

        $master = 'role';

        return view('master.index', compact(
            'config',
            'rows',
            'master'
        ));
    }


    // CREATE: Form menggunakan modal

    public function create()
    {
        return redirect()->route('role.index');
    }


    // STORE: Menyimpan Data Role

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_role' => 'required|string|max:100|unique:role,nama_role',
        ]);

        Role::create($validated);

        return redirect()->route('role.index')
            ->with('success', 'Role berhasil ditambahkan.');
    }


    // EDIT: Form menggunakan modal

    public function edit($idrole)
    {
        return redirect()->route('role.index');
    }


    // UPDATE: Memperbarui Data Role

    public function update(Request $request, $idrole)
    {
        $validated = $request->validate([
            'nama_role' => 'required|string|max:100|unique:role,nama_role,' . $idrole . ',idrole',
        ]);

        $role = Role::find($idrole);

        if (!$role) {
            return redirect()->route('role.index')
                ->with('error', 'Data role tidak ditemukan.');
        }

        $role->update($validated);

        return redirect()->route('role.index')
            ->with('success', 'Data role berhasil diperbarui.');
    }


    // DELETE: Menghapus Data Role

    public function destroy($idrole)
    {
        try {

            $role = Role::find($idrole);

            if (!$role) {
                return redirect()->route('role.index')
                    ->with('error', 'Data role tidak ditemukan.');
            }

            $role->delete();

            return redirect()->route('role.index')
                ->with('success', 'Data role berhasil dihapus.');

        } catch (QueryException $e) {

            return redirect()->route('role.index')
                ->with('error',
                    'Role tidak dapat dihapus karena masih digunakan oleh user.'
                );
        }
    }
}
