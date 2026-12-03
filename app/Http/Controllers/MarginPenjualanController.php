<?php

namespace App\Http\Controllers;

use App\Models\MarginPenjualan;
use App\Models\Penjualan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;

class MarginPenjualanController extends Controller
{
    // ==========================================
    // READ - MENAMPILKAN DATA MARGIN
    // ==========================================

    public function index()
    {
        $config = [
            'title' => 'Data Margin Penjualan',
            'columns' => [
                'persen' => 'Persentase Margin',
                'status' => 'Status',
                'nama_user' => 'Ditetapkan Oleh',
                'created_at' => 'Tanggal Dibuat',
                'updated_at' => 'Terakhir Diubah',
            ],
        ];

        // Tetap memakai VIEW yang sudah kamu buat.
        $rows = collect(DB::select(
            'SELECT
                idmargin_penjualan,
                persen,
                status,
                iduser,
                nama_user,
                created_at,
                updated_at
             FROM v_margin_penjualan
             ORDER BY created_at DESC'
        ));

        // Mengambil daftar user menggunakan Eloquent.
        $users = User::orderBy('username')
            ->get(['iduser', 'username']);

        $master = 'margin';

        return view('master.index', compact(
            'config',
            'rows',
            'users',
            'master'
        ));
    }

    // ==========================================
    // CREATE
    // ==========================================

    public function create()
    {
        return redirect()->route('margin.index');
    }

    // ==========================================
    // STORE - MENAMBAHKAN MARGIN
    // ==========================================

    public function store(Request $request)
    {
        $validated = $request->validate([
            'persen' => 'required|numeric|min:0',
            'status' => 'required|in:0,1',
            'iduser' => 'required|exists:user,iduser',
        ]);

        try {
            DB::transaction(function () use ($validated) {

                // Kunci data margin saat proses perubahan.
                $margins = MarginPenjualan::orderBy(
                    'idmargin_penjualan'
                )
                    ->lockForUpdate()
                    ->get();

                // Jika margin baru diaktifkan,
                // semua margin sebelumnya dimatikan.
                if ((int) $validated['status'] === 1) {

                    foreach ($margins as $marginLama) {
                        if ((int) $marginLama->STATUS === 1) {
                            $marginLama->STATUS = 0;
                            $marginLama->save();
                        }
                    }
                }

                // Buat margin baru.
                $marginBaru = new MarginPenjualan();

                $marginBaru->persen = $validated['persen'];
                $marginBaru->STATUS = (int) $validated['status'];
                $marginBaru->iduser = $validated['iduser'];

                $marginBaru->save();
            });

            return redirect()
                ->route('margin.index')
                ->with(
                    'success',
                    'Margin berhasil ditambahkan. Status margin lainnya sudah disesuaikan.'
                );

        } catch (QueryException $e) {

            return redirect()
                ->route('margin.index')
                ->withInput()
                ->with(
                    'error',
                    'Gagal menambahkan margin penjualan.'
                );
        }
    }

    // ==========================================
    // EDIT
    // ==========================================

    public function edit($idmargin_penjualan)
    {
        return redirect()->route('margin.index');
    }

    // ==========================================
    // UPDATE - MENGUBAH MARGIN
    // ==========================================

    public function update(Request $request, $idmargin_penjualan)
    {
        $validated = $request->validate([
            'persen' => 'required|numeric|min:0',
            'status' => 'required|in:0,1',
            'iduser' => 'required|exists:user,iduser',
        ]);

        try {
            DB::transaction(function () use (
                $validated,
                $idmargin_penjualan
            ) {

                // Kunci semua margin agar pergantian
                // margin aktif dilakukan secara konsisten.
                $margins = MarginPenjualan::orderBy(
                    'idmargin_penjualan'
                )
                    ->lockForUpdate()
                    ->get();

                $margin = $margins->firstWhere(
                    'idmargin_penjualan',
                    $idmargin_penjualan
                );

                if (!$margin) {
                    throw ValidationException::withMessages([
                        'persen' => 'Data margin tidak ditemukan.',
                    ]);
                }

                $statusLama = (int) $margin->STATUS;
                $statusBaru = (int) $validated['status'];

                // Periksa apakah persentase berubah.
                $persenBerubah =
                    abs(
                        (float) $margin->persen -
                        (float) $validated['persen']
                    ) > 0.000001;

                // Margin yang pernah dipakai penjualan
                // tidak boleh diubah persentasenya.
                if ($persenBerubah) {

                    $sudahDipakai = Penjualan::where(
                        'idmargin_penjualan',
                        $idmargin_penjualan
                    )->exists();

                    if ($sudahDipakai) {
                        throw ValidationException::withMessages([
                            'persen' =>
                                'Persentase margin ini sudah digunakan dalam transaksi. Buat margin baru jika ingin mengganti persentasenya.',
                        ]);
                    }
                }

                // Jangan mematikan satu-satunya margin aktif.
                // Pilih margin lain sebagai penggantinya.
                if ($statusLama === 1 && $statusBaru === 0) {
                    throw ValidationException::withMessages([
                        'status' =>
                            'Margin aktif tidak bisa langsung dinonaktifkan. Aktifkan margin lain sebagai penggantinya.',
                    ]);
                }

                // Jika margin ini diaktifkan,
                // semua margin lain otomatis nonaktif.
                if ($statusBaru === 1) {

                    foreach ($margins as $marginLain) {

                        if (
                            (int) $marginLain->idmargin_penjualan
                            !== (int) $idmargin_penjualan
                            && (int) $marginLain->STATUS === 1
                        ) {
                            $marginLain->STATUS = 0;
                            $marginLain->save();
                        }
                    }
                }

                // Perbarui margin yang dipilih.
                $margin->persen = $validated['persen'];
                $margin->STATUS = $statusBaru;
                $margin->iduser = $validated['iduser'];

                $margin->save();
            });

            return redirect()
                ->route('margin.index')
                ->with(
                    'success',
                    'Margin penjualan berhasil diperbarui.'
                );

        } catch (QueryException $e) {

            return redirect()
                ->route('margin.index')
                ->withInput()
                ->with(
                    'error',
                    'Gagal memperbarui margin penjualan.'
                );
        }
    }

    // ==========================================
    // DELETE - MENGHAPUS MARGIN
    // ==========================================

    public function destroy($idmargin_penjualan)
    {
        try {
            DB::transaction(function () use ($idmargin_penjualan) {

                $margin = MarginPenjualan::where(
                    'idmargin_penjualan',
                    $idmargin_penjualan
                )
                    ->lockForUpdate()
                    ->first();

                if (!$margin) {
                    throw ValidationException::withMessages([
                        'margin' => 'Data margin tidak ditemukan.',
                    ]);
                }

                // Margin yang sedang aktif tidak boleh dihapus.
                if ((int) $margin->STATUS === 1) {
                    throw ValidationException::withMessages([
                        'margin' =>
                            'Margin masih aktif. Aktifkan margin lain sebelum menghapusnya.',
                    ]);
                }

                // Margin yang sudah dipakai transaksi
                // harus tetap tersimpan untuk histori.
                $sudahDipakai = Penjualan::where(
                    'idmargin_penjualan',
                    $idmargin_penjualan
                )->exists();

                if ($sudahDipakai) {
                    throw ValidationException::withMessages([
                        'margin' =>
                            'Margin tidak dapat dihapus karena sudah digunakan dalam transaksi penjualan.',
                    ]);
                }

                $margin->delete();
            });

            return redirect()
                ->route('margin.index')
                ->with(
                    'success',
                    'Margin penjualan berhasil dihapus.'
                );

        } catch (ValidationException $e) {

            return redirect()
                ->route('margin.index')
                ->with(
                    'error',
                    collect($e->errors())
                        ->flatten()
                        ->first()
                );

        } catch (QueryException $e) {

            return redirect()
                ->route('margin.index')
                ->with(
                    'error',
                    'Margin tidak dapat dihapus karena masih digunakan.'
                );
        }
    }
}
