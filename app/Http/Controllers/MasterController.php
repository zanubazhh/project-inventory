<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Model;

class MasterController extends Controller
{
    public function index($master)
    {
        $masters = [
            'role' => [
                'title' => 'Data Role',
                'view' => 'v_role',
                'columns' => [
                    'nama_role' => 'Nama Role',
                ],
            ],

            'user' => [
                'title' => 'Data User',
                'view' => 'v_user',
                'columns' => [
                    'nama_user' => 'Nama User',
                    'nama_role' => 'Role',
                ],
            ],

            'satuan' => [
                'title' => 'Data Satuan',
                'view' => 'v_satuan',
                'columns' => [
                    'nama_satuan' => 'Nama Satuan',
                    'status' => 'Status',
                ],
            ],

            'vendor' => [
                'title' => 'Data Vendor',
                'view' => 'v_vendor',
                'columns' => [
                    'nama_vendor' => 'Nama Vendor',
                    'badan_hukum' => 'Badan Hukum',
                    'status' => 'Status',
                ],
            ],

            'barang' => [
                'title' => 'Data Barang',
                'view' => 'v_barang',
                'columns' => [
                    'nama_barang' => 'Nama Barang',
                    'jenis' => 'Jenis',
                    'nama_satuan' => 'Satuan',
                    'harga' => 'Harga',
                    'status' => 'Status',
                ],
            ],

            'margin' => [
                'title' => 'Margin Penjualan',
                'view' => 'v_margin_penjualan',
                'columns' => [
                    'persen' => 'Persentase (%)',
                    'status' => 'Status',
                    'nama_user' => 'Dibuat Oleh',
                    'created_at' => 'Tanggal Dibuat',
                    'updated_at' => 'Terakhir Diubah',
                ],
            ],
        ];

        // CEK MASTER
        abort_unless(isset($masters[$master]), 404);

        // AMBIL KONFIGURASI MASTER
        $config = $masters[$master];

        // MEMBACA DATA VIEW MENGGUNAKAN ELOQUENT
        $model = new Model();

        $model->setTable($config['view']);

        $rows = $model->newQuery()
            ->select(array_keys($config['columns']))
            ->get();

        // KIRIM DATA KE BLADE
        return view('master.index', [
            'masters' => $masters,
            'master' => $master,
            'config' => $config,
            'rows' => $rows,
        ]);
    }
}
