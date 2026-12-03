<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use App\Models\Satuan;

class SatuanController extends Controller
{
    // READ: Menampilkan Data Satuan

    public function index()
    {
        $config = [
            'title' => 'Data Satuan',
            'columns' => [
                'nama_satuan' => 'Nama Satuan',
                'status' => 'Status',
            ],
        ];

        // Mengambil data dari VIEW menggunakan Eloquent
        $rows = Satuan::from('v_satuan')
            ->select('idsatuan', 'nama_satuan', 'status')
            ->orderBy('nama_satuan')
            ->get();

        $master = 'satuan';

        return view('master.index', compact(
            'config',
            'rows',
            'master'
        ));
    }


    // CREATE

    public function create()
    {
        return redirect()->route('satuan.index');
    }


    // STORE: Menyimpan Data Satuan

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_satuan' => 'required|string|max:45|unique:satuan,nama_satuan',
            'status' => 'required|in:0,1',
        ]);

        Satuan::create($validated);

        return redirect()->route('satuan.index')
            ->with('success', 'Satuan berhasil ditambahkan.');
    }


    // EDIT

    public function edit($idsatuan)
    {
        return redirect()->route('satuan.index');
    }


    // UPDATE: Memperbarui Data Satuan

    public function update(Request $request, $idsatuan)
    {
        $validated = $request->validate([
            'nama_satuan' => 'required|string|max:45|unique:satuan,nama_satuan,' . $idsatuan . ',idsatuan',
            'status' => 'required|in:0,1',
        ]);

        $satuan = Satuan::find($idsatuan);

        if (!$satuan) {
            return redirect()->route('satuan.index')
                ->with('error', 'Data satuan tidak ditemukan.');
        }

        $satuan->update($validated);

        return redirect()->route('satuan.index')
            ->with('success', 'Data satuan berhasil diperbarui.');
    }


    // DELETE: Menghapus Data Satuan

    public function destroy($idsatuan)
    {
        try {

            $satuan = Satuan::find($idsatuan);

            if (!$satuan) {
                return redirect()->route('satuan.index')
                    ->with('error', 'Data satuan tidak ditemukan.');
            }

            $satuan->delete();

            return redirect()->route('satuan.index')
                ->with('success', 'Satuan berhasil dihapus.');

        } catch (QueryException $e) {

            return redirect()->route('satuan.index')
                ->with('error',
                    'Satuan tidak dapat dihapus karena masih digunakan oleh data barang.'
                );
        }
    }
}
