<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Barang;
use App\Models\MarginPenjualan;
use App\Models\Penjualan;
use App\Models\Pengadaan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OperasionalController extends Controller
{
    // ==========================================
    // HALAMAN OPERASIONAL LAMA
    // ==========================================

    public function index()
    {
        $stok = DB::select('CALL sp_laporan_stok()');

        $barangs = Barang::where('status', 1)
            ->orderBy('nama')
            ->get(['idbarang', 'nama', 'harga']);

        $barangs->each(function ($barang) {
            $info = DB::selectOne(
                'SELECT fn_stok_terakhir(?) AS stok',
                [$barang->idbarang]
            );

            $barang->stok = (int) ($info->stok ?? 0);

            $status = DB::selectOne(
                'SELECT fn_status_stok(?) AS keterangan',
                [$barang->stok]
            );

            $barang->keterangan = $status->keterangan ?? 'Habis';
        });

        $penjualans = Penjualan::where('status', 'P')
            ->orderByDesc('idpenjualan')
            ->get([
                'idpenjualan',
                'status',
                'subtotal_nilai',
                'ppn',
                'total_nilai',
                'idmargin_penjualan',
            ]);

        $penjualanAktifId = request('idpenjualan');

        $penjualanAktif = $penjualanAktifId
            ? $penjualans->firstWhere(
                'idpenjualan',
                (int) $penjualanAktifId
            )
            : null;

        if (!$penjualanAktif) {
            $penjualanAktif = $penjualans->first();
        }

        $penjualanAktifId = $penjualanAktif?->idpenjualan;

        $detailPenjualans = collect();

        if ($penjualanAktifId) {
            $detailPenjualans = collect(DB::select(
                'SELECT
                    dp.iddetail_penjualan,
                    dp.idbarang,
                    dp.harga_satuan,
                    dp.jumlah,
                    dp.subtotal,
                    b.nama
                 FROM detail_penjualan dp
                 JOIN barang b
                   ON b.idbarang = dp.idbarang
                 WHERE dp.penjualan_idpenjualan = ?
                 ORDER BY dp.iddetail_penjualan',
                [$penjualanAktifId]
            ));
        }

        $pengadaans = DB::table('pengadaan as p')
    ->join('vendor as v', 'v.idvendor', '=', 'p.vendor_idvendor')
    ->where('p.status', 'P')
    ->orderByDesc('p.idpengadaan')
    ->get([
        'p.idpengadaan',
        'p.vendor_idvendor',
        'p.subtotal_nilai',
        'p.total_nilai',
        'v.nama_vendor'
    ]);

$pengadaanAktifId = request('idpengadaan');

$pengadaanAktif = $pengadaanAktifId
    ? $pengadaans->firstWhere('idpengadaan', (int) $pengadaanAktifId)
    : null;

if (!$pengadaanAktif) {
    $pengadaanAktif = $pengadaans->first();
}

$pengadaanAktifId = $pengadaanAktif?->idpengadaan;

$detailPengadaans = collect();

if ($pengadaanAktifId) {
    $detailPengadaans = collect(DB::select(
        'SELECT
            dp.iddetail_pengadaan,
            dp.idbarang,
            dp.harga_satuan,
            dp.jumlah,
            dp.sub_total,
            b.nama
         FROM detail_pengadaan dp
         JOIN barang b ON b.idbarang = dp.idbarang
         WHERE dp.idpengadaan = ?
         ORDER BY dp.iddetail_pengadaan',
        [$pengadaanAktifId]
    ));
}
        $vendors = DB::table('vendor')
           ->where('status', 'A')
           ->orderBy('nama_vendor')
           ->get(['idvendor', 'nama_vendor', 'badan_hukum']);

        return view('operasional.index', compact(
            'stok',
            'barangs',
            'penjualans',
            'vendors',
            'penjualanAktif',
            'penjualanAktifId',
            'detailPenjualans',
            'pengadaans',
            'pengadaanAktif',
            'pengadaanAktifId',
            'detailPengadaans'
        ));
    }

    // ==========================================
    // HALAMAN KASIR PENJUALAN BARU
    // ==========================================

    public function kasir(Request $request)
    {
        $iduser = Auth::user()->iduser;

        // Ambil transaksi proses milik pengguna login.
        $penjualans = Penjualan::where('iduser', $iduser)
            ->where('status', 'P')
            ->orderByDesc('idpenjualan')
            ->get();

        // Tentukan transaksi yang dipilih.
        $idDipilih = $request->query('idpenjualan');

        $penjualanAktif = $idDipilih
            ? $penjualans->firstWhere(
                'idpenjualan',
                (int) $idDipilih
            )
            : $penjualans->first();

        if ($idDipilih && !$penjualanAktif) {
            abort(404, 'Transaksi tidak ditemukan.');
        }

        // Ambil margin aktif.
        $marginAktif = MarginPenjualan::where('STATUS', 1)
            ->get();

        // Margin transaksi lama mengikuti ID margin
        // saat transaksi tersebut dibuat.
        $marginTransaksi = $penjualanAktif
            ? MarginPenjualan::find(
                $penjualanAktif->idmargin_penjualan
            )
            : null;

        $marginUntukHarga = $marginTransaksi
            ?? (
                $marginAktif->count() === 1
                    ? $marginAktif->first()
                    : null
            );

        // Katalog utama menggunakan VIEW v_barang.
        // Filter memakai kode asli tabel barang agar
        // tidak terjadi error collation pada teks VIEW.
        $barangView = collect(DB::select(
            'SELECT
                v.idbarang,
                v.nama_barang,
                v.nama_satuan,
                v.harga
             FROM v_barang AS v
             INNER JOIN barang AS b
               ON b.idbarang = v.idbarang
             WHERE b.jenis = ?
               AND b.status = ?
             ORDER BY v.nama_barang',
            ['P', 1]
        ));

        // Ambil foto dari tabel barang melalui Eloquent.
        $fotoBarang = Barang::whereIn(
            'idbarang',
            $barangView->pluck('idbarang')->all()
        )
            ->get(['idbarang', 'gambar'])
            ->keyBy('idbarang');

        // Susun katalog dengan stok dan harga jual.
        $katalog = $barangView->map(
            function ($item) use (
                $marginUntukHarga,
                $fotoBarang
            ) {
                $item->gambar = $fotoBarang
                    ->get($item->idbarang)?->gambar;

                $stok = DB::selectOne(
                    'SELECT fn_stok_terakhir(?) AS jumlah',
                    [$item->idbarang]
                );

                $item->stok = (int) ($stok->jumlah ?? 0);

                $item->harga_jual = null;

                if ($marginUntukHarga) {
                    $hasil = DB::selectOne(
                        'SELECT fn_hitung_harga_jual(?, ?) AS harga_jual',
                        [
                            $item->harga,
                            $marginUntukHarga->idmargin_penjualan,
                        ]
                    );

                    $item->harga_jual = (int) $hasil->harga_jual;
                }

                // Harga modal tidak dikirim ke Blade.
                unset($item->harga);

                return $item;
            }
        );

        // Keranjang transaksi.
        $keranjang = collect();

        if ($penjualanAktif) {
            $keranjang = collect(DB::select(
                'SELECT
                    dp.idbarang,
                    b.nama,
                    b.gambar,
                    SUM(dp.jumlah) AS jumlah,
                    SUM(dp.subtotal) AS subtotal,
                    MIN(dp.harga_satuan) AS harga_satuan
                 FROM detail_penjualan AS dp
                 JOIN barang AS b
                   ON b.idbarang = dp.idbarang
                 WHERE dp.penjualan_idpenjualan = ?
                 GROUP BY
                    dp.idbarang,
                    b.nama,
                    b.gambar
                 ORDER BY b.nama',
                [$penjualanAktif->idpenjualan]
            ));
        }

        return view('operasional.kasir', compact(
            'penjualans',
            'penjualanAktif',
            'marginAktif',
            'marginUntukHarga',
            'katalog',
            'keranjang'
        ));
    }

    // ==========================================
    // BUAT TRANSAKSI KASIR BARU
    // ==========================================

    public function buatPenjualanKasir()
    {
        $margins = MarginPenjualan::where('STATUS', 1)
            ->get();

        if ($margins->count() !== 1) {
            return redirect()
                ->route('kasir.index')
                ->with(
                    'error',
                    'Harus ada tepat satu margin penjualan aktif.'
                );
        }

        try {
            $penjualan = Penjualan::create([
                'iduser' => Auth::user()->iduser,
                'idmargin_penjualan' =>
                    $margins->first()->idmargin_penjualan,
                'subtotal_nilai' => 0,
                'ppn' => 0,
                'total_nilai' => 0,
                'status' => 'P',
            ]);

            return redirect()
                ->route('kasir.index', [
                    'idpenjualan' => $penjualan->idpenjualan,
                ])
                ->with(
                    'success',
                    'Transaksi baru berhasil dibuat.'
                );

        } catch (QueryException $e) {
            return redirect()
                ->route('kasir.index')
                ->with(
                    'error',
                    'Gagal membuat transaksi.'
                );
        }
    }

    // ==========================================
    // TOMBOL PLUS DAN MINUS KASIR
    // ==========================================

    public function ubahItemKasir(Request $request)
    {
        $validated = $request->validate([
            'idpenjualan' =>
                'required|integer|exists:penjualan,idpenjualan',
            'idbarang' =>
                'required|integer|exists:barang,idbarang',
            'perubahan' =>
                'required|integer|in:-1,1',
        ]);

        $idpenjualan = (int) $validated['idpenjualan'];

        // Kasir hanya mengubah transaksi miliknya.
        $penjualan = Penjualan::where(
            'idpenjualan',
            $idpenjualan
        )
            ->where('iduser', Auth::user()->iduser)
            ->where('status', 'P')
            ->first();

        if (!$penjualan) {
            return redirect()
                ->route('kasir.index')
                ->with(
                    'error',
                    'Transaksi tidak ditemukan atau sudah selesai.'
                );
        }

        try {
            // SP sudah menghitung ulang subtotal,
            // PPN, dan total secara otomatis.
            DB::statement(
                'CALL sp_ubah_item_penjualan(?, ?, ?)',
                [
                    $idpenjualan,
                    $validated['idbarang'],
                    $validated['perubahan'],
                ]
            );

            return redirect()
                ->route('kasir.index', [
                    'idpenjualan' => $idpenjualan,
                ]);

        } catch (QueryException $e) {
            return redirect()
                ->route('kasir.index', [
                    'idpenjualan' => $idpenjualan,
                ])
                ->with(
                    'error',
                    'Gagal mengubah jumlah barang. Periksa stok tersedia.'
                );
        }
    }

    // ==========================================
    // CHECKOUT KASIR
    // ==========================================

    public function checkoutKasir($idpenjualan)
    {
        $penjualan = Penjualan::where(
            'idpenjualan',
            $idpenjualan
        )
            ->where('iduser', Auth::user()->iduser)
            ->where('status', 'P')
            ->first();

        if (!$penjualan) {
            return redirect()
                ->route('kasir.index')
                ->with(
                    'error',
                    'Transaksi tidak ditemukan atau sudah selesai.'
                );
        }

        try {
            // SP menangani transaksi database,
            // pengurangan stok, dan COMMIT.
            DB::statement(
                'CALL sp_selesaikan_penjualan(?)',
                [$idpenjualan]
            );

            return redirect()
                ->route('kasir.index')
                ->with(
                    'success',
                    'Pembayaran berhasil. Stok barang sudah diperbarui.'
                );

        } catch (QueryException $e) {
            return redirect()
                ->route('kasir.index', [
                    'idpenjualan' => $idpenjualan,
                ])
                ->with(
                    'error',
                    'Checkout gagal. Periksa stok dan status transaksi.'
                );
        }
    }

    // ==========================================
    // BUAT PENJUALAN - OPERASIONAL LAMA
    // ==========================================

    public function buatPenjualan()
    {
        $margins = MarginPenjualan::where('STATUS', 1)
            ->get();

        if ($margins->count() !== 1) {
            return redirect()
                ->route('operasional.index')
                ->with(
                    'error',
                    'Harus ada satu margin aktif.'
                );
        }

        try {
            $penjualan = Penjualan::create([
                'iduser' => Auth::user()->iduser,
                'idmargin_penjualan' =>
                    $margins->first()->idmargin_penjualan,
                'subtotal_nilai' => 0,
                'ppn' => 0,
                'total_nilai' => 0,
                'status' => 'P',
            ]);

            return redirect()
                ->route('operasional.index', [
                    'idpenjualan' => $penjualan->idpenjualan,
                ])
                ->with(
                    'success',
                    'Transaksi berhasil dibuat.'
                );

        } catch (QueryException $e) {
            return redirect()
                ->route('operasional.index')
                ->with(
                    'error',
                    'Gagal membuat transaksi.'
                );
        }
    }

    // ==========================================
    // TAMBAH ITEM - OPERASIONAL LAMA
    // ==========================================

    public function tambahItemPenjualan(Request $request)
    {
        $validated = $request->validate([
            'idpenjualan' =>
                'required|exists:penjualan,idpenjualan',
            'idbarang' =>
                'required|exists:barang,idbarang',
            'jumlah' =>
                'required|integer|min:1',
        ]);

        try {
            DB::statement(
                'CALL sp_tambah_item_penjualan(?, ?, ?)',
                [
                    $validated['idpenjualan'],
                    $validated['idbarang'],
                    $validated['jumlah'],
                ]
            );

            // SP baru sudah menghitung ulang total.
            return redirect()
                ->route('operasional.index', [
                    'idpenjualan' => $validated['idpenjualan'],
                ])
                ->with(
                    'success',
                    'Barang berhasil ditambahkan.'
                );

        } catch (QueryException $e) {
            return redirect()
                ->route('operasional.index', [
                    'idpenjualan' => $validated['idpenjualan'],
                ])
                ->with(
                    'error',
                    'Gagal menambahkan barang.'
                );
        }
    }

    // ==========================================
    // SELESAIKAN PENJUALAN - OPERASIONAL LAMA
    // ==========================================

    public function selesaikanPenjualan($idpenjualan)
    {
        try {
            DB::statement(
                'CALL sp_selesaikan_penjualan(?)',
                [$idpenjualan]
            );

            return redirect()
                ->route('operasional.index')
                ->with(
                    'success',
                    'Transaksi berhasil diselesaikan.'
                );

        } catch (QueryException $e) {
            return redirect()
                ->route('operasional.index', [
                    'idpenjualan' => $idpenjualan,
                ])
                ->with(
                    'error',
                    'Gagal menyelesaikan transaksi.'
                );
        }
    }

    // ==========================================
    // TAMBAH ITEM PENGADAAN - TETAP DIPERTAHANKAN
    // ==========================================



public function tambahItemPengadaan(Request $request)
{
    $validated = $request->validate([
        'idpengadaan' => 'required|integer|exists:pengadaan,idpengadaan',
        'idbarang' => 'required|integer|exists:barang,idbarang',
        'jumlah' => 'required|integer|min:1',
    ]);

    // Pastikan transaksi masih dalam proses
    $pengadaan = DB::table('pengadaan')
        ->where('idpengadaan', $validated['idpengadaan'])
        ->where('status', 'P')
        ->first();

    if (!$pengadaan) {
        return redirect()
            ->route('pengadaan.index')
            ->with('error', 'Transaksi pengadaan tidak ditemukan atau sudah selesai.');
    }

    // Pastikan barang disediakan oleh vendor transaksi
    $barangVendor = DB::table('vendor_barang as vb')
        ->join('barang as b', 'b.idbarang', '=', 'vb.idbarang')
        ->where('vb.idvendor', $pengadaan->vendor_idvendor)
        ->where('vb.idbarang', $validated['idbarang'])
        ->where('b.status', 1)
        ->exists();

    if (!$barangVendor) {
        return redirect()
            ->route('pengadaan.index', [
                'idpengadaan' => $pengadaan->idpengadaan
            ])
            ->with('error', 'Barang tidak tersedia dari vendor ini.');
    }

    try {
        // Harga diambil otomatis oleh Stored Procedure
        // berdasarkan harga Master Barang
        DB::statement(
            'CALL sp_tambah_item_pengadaan(?, ?, ?)',
            [
                $validated['idpengadaan'],
                $validated['idbarang'],
                $validated['jumlah'],
            ]
        );

        return redirect()
            ->route('pengadaan.index', [
                'idpengadaan' => $validated['idpengadaan']
            ])
            ->with('success', 'Barang pengadaan berhasil ditambahkan.');

    } catch (QueryException $e) {
        return redirect()
            ->route('pengadaan.index', [
                'idpengadaan' => $validated['idpengadaan']
            ])
            ->with('error', 'Gagal menambahkan barang pengadaan.');
    }
}


    // ==========================================
    // BUAT TRANSAKSI PENGADAAN BARU
    // ==========================================

    public function buatPengadaan(Request $request)
    {
        $validated = $request->validate([
            'vendor_idvendor' => 'required|integer|exists:vendor,idvendor',
        ]);

        // Pastikan vendor masih aktif
        $vendor = DB::table('vendor')
            ->where('idvendor', $validated['vendor_idvendor'])
            ->where('status', 'A')
            ->first();

        if (!$vendor) {
            return redirect()
                ->route('pengadaan.index')
                ->with('error', 'Vendor tidak ditemukan atau nonaktif.');
        }

        try {
            // Buat transaksi pengadaan baru
            $idpengadaan = DB::table('pengadaan')->insertGetId([
                'timestamp' => now(),
                'user_iduser' => Auth::user()->iduser,
                'status' => 'P',
                'vendor_idvendor' => $vendor->idvendor,
                'subtotal_nilai' => 0,
                'ppn' => 0,
                'total_nilai' => 0,
            ]);

            return redirect()
                ->route('pengadaan.index', [
                    'idpengadaan' => $idpengadaan
                ])
                ->with(
                    'success',
                    'Transaksi pengadaan berhasil dibuat.'
                );

        } catch (QueryException $e) {
            return redirect()
                ->route('pengadaan.index')
                ->with(
                    'error',
                    'Gagal membuat transaksi pengadaan.'
                );
        }
    }




public function pengadaan(Request $request)
{
    // 1. Ambil vendor aktif
    $vendors = DB::table('vendor')
        ->where('status', 'A')
        ->orderBy('nama_vendor')
        ->get([
            'idvendor',
            'nama_vendor',
            'badan_hukum'
        ]);

    // 2. Ambil transaksi pengadaan yang masih proses
    $pengadaans = DB::table('pengadaan as p')
        ->join('vendor as v', 'v.idvendor', '=', 'p.vendor_idvendor')
        ->where('p.status', 'P')
        ->orderByDesc('p.idpengadaan')
        ->select(
            'p.idpengadaan',
            'p.vendor_idvendor',
            'p.subtotal_nilai',
            'p.ppn',
            'p.total_nilai',
            'v.nama_vendor'
        )
        ->get();

    // 3. Tentukan vendor yang dipilih
    $idpengadaan = $request->query('idpengadaan');
    $vendorDipilihId = $request->query('vendor_idvendor');

    if ($idpengadaan) {

        $pengadaanAktif = $pengadaans->firstWhere(
            'idpengadaan',
            (int) $idpengadaan
        );

        if (!$pengadaanAktif) {
            abort(404, 'Transaksi pengadaan tidak ditemukan.');
        }

        $vendorDipilihId = $pengadaanAktif->vendor_idvendor;

    } elseif ($vendorDipilihId) {

        $vendorValid = $vendors->firstWhere(
            'idvendor',
            (int) $vendorDipilihId
        );

        if (!$vendorValid) {
            abort(404, 'Vendor tidak ditemukan atau tidak aktif.');
        }

        $pengadaanAktif = $pengadaans->firstWhere(
            'vendor_idvendor',
            (int) $vendorDipilihId
        );

    } else {

        $pengadaanAktif = $pengadaans->first();

        $vendorDipilihId = $pengadaanAktif?->vendor_idvendor;
    }

    $pengadaanAktifId = $pengadaanAktif?->idpengadaan;

    // 4. Ambil katalog sesuai vendor yang dipilih
    $barangs = collect();

    if ($vendorDipilihId) {

        $barangs = DB::table('vendor_barang as vb')
            ->join(
                'barang as b',
                'b.idbarang',
                '=',
                'vb.idbarang'
            )
            ->where('vb.idvendor', $vendorDipilihId)
            ->where('b.status', 1)
            ->orderBy('b.nama')
            ->get([
                'b.idbarang',
                'b.nama',
                'b.harga',
                'b.gambar'
            ]);
    }

    // 5. Ambil detail keranjang
    $detailPengadaans = collect();

    if ($pengadaanAktif) {

        $detailPengadaans = DB::table('detail_pengadaan as dp')
            ->join(
                'barang as b',
                'b.idbarang',
                '=',
                'dp.idbarang'
            )
            ->where(
                'dp.idpengadaan',
                $pengadaanAktif->idpengadaan
            )
            ->select(
                'dp.iddetail_pengadaan',
                'dp.idbarang',
                'dp.harga_satuan',
                'dp.jumlah',
                'dp.sub_total',
                'b.nama'
            )
            ->orderBy('dp.iddetail_pengadaan')
            ->get();
    }

    // 6. Kirim data ke Blade
    return view('operasional.pengadaan', compact(
        'vendors',
        'barangs',
        'pengadaans',
        'pengadaanAktif',
        'pengadaanAktifId',
        'vendorDipilihId',
        'detailPengadaans'
    ));

}


    // ==========================================
    // HALAMAN PENERIMAAN
    // ==========================================


public function penerimaan()
{
    // PENGADAAN YANG MASIH PROSES DAN SUDAH MEMILIKI BARANG
    $pengadaans = DB::table('pengadaan as p')
        ->join('vendor as v', 'v.idvendor', '=', 'p.vendor_idvendor')
        ->where('p.status', 'P')
        ->whereExists(function ($query) {
            $query->select(DB::raw(1))
                ->from('detail_pengadaan as dp')
                ->whereColumn('dp.idpengadaan', 'p.idpengadaan');
        })
        ->orderByDesc('p.idpengadaan')
        ->select(
            'p.idpengadaan',
            'p.timestamp',
            'p.subtotal_nilai',
            'p.ppn',
            'p.total_nilai',
            'v.nama_vendor'
        )
        ->get();

    // DETAIL BARANG PENGADAAN
    $detailPengadaans = collect();

    if ($pengadaans->isNotEmpty()) {
        $detailPengadaans = DB::table('detail_pengadaan as dp')
            ->join('barang as b', 'b.idbarang', '=', 'dp.idbarang')
            ->whereIn(
                'dp.idpengadaan',
                $pengadaans->pluck('idpengadaan')
            )
            ->select(
                'dp.idpengadaan',
                'dp.iddetail_pengadaan',
                'dp.idbarang',
                'dp.jumlah',
                'dp.harga_satuan',
                'dp.sub_total',
                'b.nama'
            )
            ->orderBy('dp.iddetail_pengadaan')
            ->get()
            ->groupBy('idpengadaan');
    }

    // HISTORY PENERIMAAN YANG SUDAH SELESAI
    $historyPenerimaan = DB::table('detail_penerimaan as dpn')
        ->join('penerimaan as pn', 'pn.idpenerimaan', '=', 'dpn.idpenerimaan')
        ->join('pengadaan as p', 'p.idpengadaan', '=', 'pn.idpengadaan')
        ->join('vendor as v', 'v.idvendor', '=', 'p.vendor_idvendor')
        ->join('barang as b', 'b.idbarang', '=', 'dpn.barang_idbarang')
        ->where('pn.status', 'S')
        ->select(
            'pn.created_at as tanggal_penerimaan',
            'v.nama_vendor',
            'b.nama as nama_barang',
            'dpn.jumlah_terima',
            'dpn.harga_satuan_terima',
            'dpn.sub_total_terima'
        )
        ->orderByDesc('pn.created_at')
        ->orderBy('dpn.iddetail_penerimaan')
        ->get();

    return view('operasional.penerimaan', compact(
        'pengadaans',
        'detailPengadaans',
        'historyPenerimaan'
    ));
}


    // ==========================================
    // SELESAIKAN PENGADAAN
    // ==========================================

    public function selesaikanPengadaan($idpengadaan)
    {
        try {

            DB::transaction(function () use ($idpengadaan) {

                // Kunci transaksi pengadaan
                $pengadaan = DB::table('pengadaan')
                    ->where('idpengadaan', $idpengadaan)
                    ->lockForUpdate()
                    ->first();

                if (!$pengadaan || $pengadaan->status !== 'P') {
                    throw new \RuntimeException(
                        'Pengadaan tidak ditemukan atau bukan berstatus Proses.'
                    );
                }

                // Ambil seluruh barang pesanan
                $items = DB::table('detail_pengadaan')
                    ->where('idpengadaan', $idpengadaan)
                    ->orderBy('iddetail_pengadaan')
                    ->get();

                if ($items->isEmpty()) {
                    throw new \RuntimeException(
                        'Pengadaan belum memiliki barang.'
                    );
                }

                // Cari penerimaan yang masih proses
                $daftarPenerimaan = DB::table('penerimaan')
                    ->where('idpengadaan', $idpengadaan)
                    ->orderByDesc('idpenerimaan')
                    ->lockForUpdate()
                    ->get();

                if ($daftarPenerimaan->contains(
                    fn ($item) => $item->status !== 'P'
                )) {
                    throw new \RuntimeException(
                        'Pengadaan sudah memiliki penerimaan selesai atau batal.'
                    );
                }

                $penerimaanProses = $daftarPenerimaan
                    ->where('status', 'P');

                if ($penerimaanProses->count() > 1) {
                    throw new \RuntimeException(
                        'Terdapat lebih dari satu transaksi penerimaan proses.'
                    );
                }

                $penerimaan = $penerimaanProses->first();

                // Buat penerimaan jika belum tersedia
                if (!$penerimaan) {

                    $idpenerimaan = DB::table('penerimaan')
                        ->insertGetId([
                            'idpengadaan' => $idpengadaan,
                            'iduser' => Auth::user()->iduser,
                            'status' => 'P',
                        ]);

                } else {
                    $idpenerimaan = $penerimaan->idpenerimaan;
                }

                // Pastikan detail penerimaan tidak tersebar
                // ke beberapa transaksi penerimaan
                $receiptIds = DB::table('detail_penerimaan as dpn')
                    ->join(
                        'detail_pengadaan as dp',
                        'dp.iddetail_pengadaan',
                        '=',
                        'dpn.iddetail_pengadaan'
                    )
                    ->where('dp.idpengadaan', $idpengadaan)
                    ->distinct()
                    ->pluck('dpn.idpenerimaan');

                if ($receiptIds->contains(
                    fn ($id) => (int) $id !== (int) $idpenerimaan
                )) {
                    throw new \RuntimeException(
                        'Detail pengadaan memiliki data penerimaan lain.'
                    );
                }

                // Masukkan sisa jumlah pesanan ke penerimaan
                foreach ($items as $item) {

                    $sudahDiterima = (int) DB::table('detail_penerimaan')
                        ->where('idpenerimaan', $idpenerimaan)
                        ->where(
                            'iddetail_pengadaan',
                            $item->iddetail_pengadaan
                        )
                        ->sum('jumlah_terima');

                    $sisa = (int) $item->jumlah - $sudahDiterima;

                    if ($sisa < 0) {
                        throw new \RuntimeException(
                            'Jumlah penerimaan melebihi pesanan.'
                        );
                    }

                    if ($sisa > 0) {

                        DB::table('detail_penerimaan')->insert([
                            'idpenerimaan' => $idpenerimaan,
                            'iddetail_pengadaan' => $item->iddetail_pengadaan,
                            'barang_idbarang' => $item->idbarang,
                            'jumlah_terima' => $sisa,
                            'harga_satuan_terima' => $item->harga_satuan,
                            'sub_total_terima' =>
                                $item->harga_satuan * $sisa,
                        ]);

                    }
                }

                // Pastikan terdapat barang yang diterima
                $jumlahDetail = DB::table('detail_penerimaan')
                    ->where('idpenerimaan', $idpenerimaan)
                    ->count();

                if ($jumlahDetail === 0) {
                    throw new \RuntimeException(
                        'Tidak ada barang yang dapat diterima.'
                    );
                }

                // Ubah status penerimaan menjadi Selesai.
                // Trigger AFTER UPDATE akan menambahkan stok.
                $updated = DB::table('penerimaan')
                    ->where('idpenerimaan', $idpenerimaan)
                    ->where('status', 'P')
                    ->update([
                        'status' => 'S',
                    ]);

                if ($updated !== 1) {
                    throw new \RuntimeException(
                        'Gagal menyelesaikan penerimaan.'
                    );
                }

                // Pastikan Trigger mengubah pengadaan
                $statusAkhir = DB::table('pengadaan')
                    ->where('idpengadaan', $idpengadaan)
                    ->value('status');

                if ($statusAkhir !== 'S') {
                    throw new \RuntimeException(
                        'Status pengadaan gagal diperbarui.'
                    );
                }

            });

            return redirect()
                ->route('penerimaan.index')
                ->with(
                    'success',
                    'Pengadaan berhasil diselesaikan. Stok sudah diperbarui.'
                );

        } catch (\Throwable $e) {

            return redirect()
                ->route('penerimaan.index')
                ->with(
                    'error',
                    $e instanceof \RuntimeException
                        ? $e->getMessage()
                        : 'Gagal menyelesaikan pengadaan. Periksa database.'
                );
        }
    }


    // ==========================================
    // BATALKAN PENGADAAN
    // ==========================================



public function batalkanPengadaan($idpengadaan)
{
    try {
        DB::transaction(function () use ($idpengadaan) {

            // 1. Kunci dan validasi pengadaan
            $pengadaan = DB::table('pengadaan')
                ->where('idpengadaan', $idpengadaan)
                ->lockForUpdate()
                ->first();

            if (!$pengadaan || $pengadaan->status !== 'P') {
                throw new \RuntimeException(
                    'Pengadaan tidak ditemukan atau bukan berstatus Proses.'
                );
            }

            // 2. Ambil detail pengadaan
            $items = DB::table('detail_pengadaan')
                ->where('idpengadaan', $idpengadaan)
                ->orderBy('iddetail_pengadaan')
                ->get();

            if ($items->isEmpty()) {
                throw new \RuntimeException(
                    'Pengadaan belum memiliki barang.'
                );
            }

            // 3. Cari atau buat penerimaan
            $penerimaan = DB::table('penerimaan')
                ->where('idpengadaan', $idpengadaan)
                ->lockForUpdate()
                ->first();

            if ($penerimaan && $penerimaan->status !== 'P') {
                throw new \RuntimeException(
                    'Penerimaan sudah selesai atau dibatalkan.'
                );
            }

            if (!$penerimaan) {
                $idpenerimaan = DB::table('penerimaan')
                    ->insertGetId([
                        'idpengadaan' => $idpengadaan,
                        'iduser' => Auth::user()->iduser,
                        'status' => 'P',
                    ]);
            } else {
                $idpenerimaan = $penerimaan->idpenerimaan;
            }

            // 4. Pastikan belum ada retur sebelumnya
            $returAda = DB::table('retur_barang')
                ->where('idpenerimaan', $idpenerimaan)
                ->exists();

            if ($returAda) {
                throw new \RuntimeException(
                    'Retur untuk penerimaan ini sudah tercatat.'
                );
            }

            // 5. Masukkan seluruh barang pesanan
            // ke detail_penerimaan agar bisa direferensikan
            // oleh detail_retur sesuai ERD.
            foreach ($items as $item) {

                $sudahDicatat = (int) DB::table('detail_penerimaan')
                    ->where('idpenerimaan', $idpenerimaan)
                    ->where(
                        'iddetail_pengadaan',
                        $item->iddetail_pengadaan
                    )
                    ->sum('jumlah_terima');

                $sisa = (int) $item->jumlah - $sudahDicatat;

                if ($sisa < 0) {
                    throw new \RuntimeException(
                        'Jumlah penerimaan melebihi jumlah pesanan.'
                    );
                }

                if ($sisa > 0) {
                    DB::table('detail_penerimaan')->insert([
                        'idpenerimaan' => $idpenerimaan,
                        'iddetail_pengadaan' => $item->iddetail_pengadaan,
                        'barang_idbarang' => $item->idbarang,
                        'jumlah_terima' => $sisa,
                        'harga_satuan_terima' => $item->harga_satuan,
                        'sub_total_terima' =>
                            $item->harga_satuan * $sisa,
                    ]);
                }
            }

            // 6. Ambil detail penerimaan
            $details = DB::table('detail_penerimaan')
                ->where('idpenerimaan', $idpenerimaan)
                ->orderBy('iddetail_penerimaan')
                ->get();

            if ($details->isEmpty()) {
                throw new \RuntimeException(
                    'Detail penerimaan tidak ditemukan.'
                );
            }

            // 7. Buat transaksi retur
            $idretur = DB::table('retur_barang')
                ->insertGetId([
                    'idpenerimaan' => $idpenerimaan,
                    'iduser' => Auth::user()->iduser,
                ]);

            // 8. Masukkan rincian barang ke detail_retur
            foreach ($details as $detail) {
                DB::table('detail_retur')->insert([
                    'jumlah' => $detail->jumlah_terima,
                    'alasan' => 'Pengadaan dibatalkan sebelum barang diterima.',
                    'idretur' => $idretur,
                    'iddetail_penerimaan' =>
                        $detail->iddetail_penerimaan,
                ]);
            }

            // 9. Ubah status penerimaan menjadi Batal.
            // Trigger AFTER UPDATE akan mengubah pengadaan
            // menjadi Batal. Tidak ada stok yang ditambahkan.
            $updated = DB::table('penerimaan')
                ->where('idpenerimaan', $idpenerimaan)
                ->where('status', 'P')
                ->update([
                    'status' => 'B',
                ]);

            if ($updated !== 1) {
                throw new \RuntimeException(
                    'Gagal membatalkan penerimaan.'
                );
            }

            // 10. Pastikan status pengadaan berubah
            $statusAkhir = DB::table('pengadaan')
                ->where('idpengadaan', $idpengadaan)
                ->value('status');

            if ($statusAkhir !== 'B') {
                throw new \RuntimeException(
                    'Status pengadaan gagal diperbarui.'
                );
            }
        });

        return redirect()
            ->route('penerimaan.index')
            ->with(
                'success',
                'Pengadaan dibatalkan dan berhasil masuk ke Retur Barang.'
            );

    } catch (\Throwable $e) {

        return redirect()
            ->route('penerimaan.index')
            ->with(
                'error',
                $e instanceof \RuntimeException
                    ? $e->getMessage()
                    : 'Gagal membatalkan pengadaan. Periksa database.'
            );
    }
}


// ==========================================
// HALAMAN RETUR BARANG
// ==========================================

public function returBarang()
{
    $returBarangs = DB::table('retur_barang as rb')
        ->join(
            'penerimaan as pn',
            'pn.idpenerimaan',
            '=',
            'rb.idpenerimaan'
        )
        ->join(
            'pengadaan as p',
            'p.idpengadaan',
            '=',
            'pn.idpengadaan'
        )
        ->join(
            'vendor as v',
            'v.idvendor',
            '=',
            'p.vendor_idvendor'
        )
        ->join(
            'detail_retur as dr',
            'dr.idretur',
            '=',
            'rb.idretur'
        )
        ->join(
            'detail_penerimaan as dpn',
            'dpn.iddetail_penerimaan',
            '=',
            'dr.iddetail_penerimaan'
        )
        ->join(
            'barang as b',
            'b.idbarang',
            '=',
            'dpn.barang_idbarang'
        )
        ->where('pn.status', 'B')
        ->select(
            'rb.created_at as tanggal_retur',
            'v.nama_vendor',
            'b.nama as nama_barang',
            'dr.jumlah',
            'dr.alasan',
            'dpn.harga_satuan_terima',
            DB::raw(
                'dr.jumlah * dpn.harga_satuan_terima as subtotal_retur'
            )
        )
        ->orderByDesc('rb.created_at')
        ->orderBy('dr.iddetail_retur')
        ->get();

    return view('operasional.retur', compact(
        'returBarangs'
    ));
}


// ==========================================
// HALAMAN STOK BARANG
// ==========================================


public function stokBarang()
{
    // DATA STOK TERKINI DARI STORED PROCEDURE
    $stok = DB::select('CALL sp_laporan_stok()');

    // AMBIL GAMBAR DARI MASTER BARANG MENGGUNAKAN ELOQUENT
    $gambarBarang = \App\Models\Barang::all()
        ->keyBy('nama');

    // HUBUNGKAN GAMBAR DENGAN DATA STOK
    foreach ($stok as $item) {
        $barang = $gambarBarang->get($item->nama_barang);

        $item->gambar = $barang ? $barang->gambar : null;
    }

    // RIWAYAT KARTU STOK (TETAP SEPERTI SEMULA)
    $riwayatStok = DB::table('kartu_stok as ks')
        ->join(
            'barang as b',
            'b.idbarang',
            '=',
            'ks.idbarang'
        )
        ->select(
            'b.nama as nama_barang',
            'ks.jenis_transaksi',
            'ks.masuk',
            'ks.keluar',
            'ks.stock',
            'ks.created_at'
        )
        ->orderByDesc('ks.idkartu_stok')
        ->limit(100)
        ->get();

    return view('operasional.stok', compact(
        'stok',
        'riwayatStok'
    ));
}
}
