<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\QueryException;
use App\Models\Barang;

class BarangController extends Controller
{
    // READ
    public function index()
    {
        $config = [
            'title' => 'Data Barang',
            'columns' => [
                'gambar' => 'Foto',
                'nama_barang' => 'Nama Barang',
                'jenis' => 'Jenis',
                'nama_satuan' => 'Satuan',
                'harga' => 'Harga',
                'status' => 'Status',
            ],
        ];

        // Tetap menggunakan VIEW database yang sudah ada.
        $rows = DB::select('SELECT * FROM v_barang');

        $satuan = DB::select(
            'SELECT * FROM satuan
             WHERE status = ?
             ORDER BY nama_satuan',
            [1]
        );

        // Foto diambil dari tabel barang asli.
        // Jadi VIEW v_barang tidak harus diubah.
        $barangForms = Barang::all()->keyBy('idbarang');

        $master = 'barang';

        return view('master.index', compact(
            'config',
            'rows',
            'satuan',
            'barangForms',
            'master'
        ));
    }

    // CREATE
    public function create()
    {
        return redirect()->route('barang.index');
    }

    // STORE
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:45',
            'jenis' => 'required|in:B,P',
            'idsatuan' => 'required|exists:satuan,idsatuan',
            'harga' => 'required|integer|min:0',
            'status' => 'required|in:0,1',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Jangan masukkan objek upload langsung ke database.
        unset($validated['gambar']);

        $pathGambar = null;

        try {
            if ($request->hasFile('gambar')) {
                $pathGambar = $request->file('gambar')
                    ->store('barang', 'public');

                if (!$pathGambar) {
                    throw new \RuntimeException(
                        'Gagal menyimpan foto barang.'
                    );
                }

                $validated['gambar'] = $pathGambar;
            }

            Barang::create($validated);

            return redirect()
                ->route('barang.index')
                ->with('success', 'Barang berhasil ditambahkan.');

        } catch (\Throwable $e) {
            // Hapus foto baru jika penyimpanan database gagal.
            if ($pathGambar) {
                Storage::disk('public')->delete($pathGambar);
            }

            return redirect()
                ->route('barang.index')
                ->withInput()
                ->with('error', 'Barang gagal ditambahkan.');
        }
    }

    // EDIT
    public function edit($idbarang)
    {
        return redirect()->route('barang.index');
    }

    // UPDATE
    public function update(Request $request, $idbarang)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:45',
            'jenis' => 'required|in:B,P',
            'idsatuan' => 'required|exists:satuan,idsatuan',
            'harga' => 'required|integer|min:0',
            'status' => 'required|in:0,1',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $barang = Barang::find($idbarang);

        if (!$barang) {
            return redirect()
                ->route('barang.index')
                ->with('error', 'Data barang tidak ditemukan.');
        }

        unset($validated['gambar']);

        $gambarLama = $barang->gambar;
        $gambarBaru = null;

        try {
            if ($request->hasFile('gambar')) {
                $gambarBaru = $request->file('gambar')
                    ->store('barang', 'public');

                if (!$gambarBaru) {
                    throw new \RuntimeException(
                        'Gagal menyimpan foto baru.'
                    );
                }

                $validated['gambar'] = $gambarBaru;
            }

            $barang->update($validated);

            // Foto lama baru dihapus setelah update berhasil.
            if ($gambarBaru && $gambarLama) {
                Storage::disk('public')->delete($gambarLama);
            }

            return redirect()
                ->route('barang.index')
                ->with('success', 'Data barang berhasil diperbarui.');

        } catch (\Throwable $e) {
            if ($gambarBaru) {
                Storage::disk('public')->delete($gambarBaru);
            }

            return redirect()
                ->route('barang.index')
                ->withInput()
                ->with('error', 'Gagal memperbarui data barang.');
        }
    }

    // DELETE
    public function destroy($idbarang)
    {
        try {
            $barang = Barang::find($idbarang);

            if (!$barang) {
                return redirect()
                    ->route('barang.index')
                    ->with('error', 'Data barang tidak ditemukan.');
            }

            $gambarLama = $barang->gambar;

            $barang->delete();

            // Foto dihapus setelah data barang berhasil dihapus.
            if ($gambarLama) {
                Storage::disk('public')->delete($gambarLama);
            }

            return redirect()
                ->route('barang.index')
                ->with('success', 'Data barang berhasil dihapus.');

        } catch (QueryException $e) {
            return redirect()
                ->route('barang.index')
                ->with(
                    'error',
                    'Barang tidak dapat dihapus karena sudah digunakan dalam transaksi. Silakan nonaktifkan barang tersebut.'
                );
        }
    }
}
