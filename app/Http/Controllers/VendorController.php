<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use App\Models\Vendor;

class VendorController extends Controller
{
    // READ: Menampilkan Data Vendor

    public function index()
    {
        $config = [
            'title' => 'Data Vendor',
            'columns' => [
                'nama_vendor' => 'Nama Vendor',
                'badan_hukum' => 'Badan Hukum',
                'status' => 'Status',
            ],
        ];

        // Mengambil data dari VIEW menggunakan Eloquent
        $rows = Vendor::from('v_vendor')
            ->select(
                'idvendor',
                'nama_vendor',
                'badan_hukum',
                'kode_badan_hukum',
                'status',
                'kode_status'
            )
            ->orderBy('nama_vendor')
            ->get();

        $master = 'vendor';

        return view('master.index', compact(
            'config',
            'rows',
            'master'
        ));
    }


    // CREATE

    public function create()
    {
        return redirect()->route('vendor.index');
    }


    // STORE: Menyimpan Data Vendor

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_vendor' => 'required|string|max:100|unique:vendor,nama_vendor',
            'badan_hukum' => 'required|in:P,C,U,N',
            'status' => 'required|in:A,N',
        ]);

        Vendor::create($validated);

        return redirect()->route('vendor.index')
            ->with('success', 'Vendor berhasil ditambahkan.');
    }


    // EDIT

    public function edit($idvendor)
    {
        return redirect()->route('vendor.index');
    }


    // UPDATE: Memperbarui Data Vendor

    public function update(Request $request, $idvendor)
    {
        $validated = $request->validate([
            'nama_vendor' => 'required|string|max:100|unique:vendor,nama_vendor,' . $idvendor . ',idvendor',
            'badan_hukum' => 'required|in:P,C,U,N',
            'status' => 'required|in:A,N',
        ]);

        $vendor = Vendor::find($idvendor);

        if (!$vendor) {
            return redirect()->route('vendor.index')
                ->with('error', 'Data vendor tidak ditemukan.');
        }

        $vendor->update($validated);

        return redirect()->route('vendor.index')
            ->with('success', 'Data vendor berhasil diperbarui.');
    }


    // DELETE: Menghapus Data Vendor

    public function destroy($idvendor)
    {
        try {

            $vendor = Vendor::find($idvendor);

            if (!$vendor) {
                return redirect()->route('vendor.index')
                    ->with('error', 'Data vendor tidak ditemukan.');
            }

            $vendor->delete();

            return redirect()->route('vendor.index')
                ->with('success', 'Vendor berhasil dihapus.');

        } catch (QueryException $e) {

            return redirect()->route('vendor.index')
                ->with('error',
                    'Vendor tidak dapat dihapus karena masih digunakan dalam data pengadaan.'
                );
        }
    }
}
