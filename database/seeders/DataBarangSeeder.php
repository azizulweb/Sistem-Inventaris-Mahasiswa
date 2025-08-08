<?php

namespace Database\Seeders;

use App\Models\DataBarang;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DataBarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'nama_barang' => 'Proyektor',
                'harga_satuan' => 1500000,
                'spesifikasi' => 'Proyektor dengan kualitas tinggi',
                'gambar' => 'gambar_barang/camera.png',
                'organisasi_id' => 1,
                'quantity' => 2
            ],
            [
                'nama_barang' => 'Camera',
                'harga_satuan' => 2000000,
                'spesifikasi' => ' Camera dengan kualitas tinggi',
                'gambar' => 'gambar_barang/proyektor.jpeg',
                'organisasi_id' => 1,
                'quantity' => 2
            ],
            [
                'nama_barang' => 'Handy Talky',
                'harga_satuan' => 5000000,
                'spesifikasi' => 'Handy Talky dengan kualitas tinggi',
                'gambar' => 'gambar_barang/Laptop.jpeg',
                'organisasi_id' => 1,
                'quantity' => 2
            ],
            [
                'nama_barang' => 'Laptop',
                'harga_satuan' => 1500000,
                'spesifikasi' => ' Lenovo Ryzen SSD 512Gb RAM 4GB',
                'gambar' => 'gambar_barang/guitar.png',
                'organisasi_id' => 2,
                'quantity' => 2
            ],
            [
                'nama_barang' => 'Lemari',
                'harga_satuan' => 7000000,
                'spesifikasi' => ' Lemari dengan kualitas tinggi',
                'gambar' => 'gambar_barang/guitar.png',
                'organisasi_id' => 3,
                'quantity' => 2
            ],
            [
                'nama_barang' => 'Buku Standar Akuntansi Keuangan',
                'harga_satuan' => 7000000,
                'spesifikasi' => ' SAK standard akuntansi keuangan Tahun 2019 & 2020',
                'gambar' => 'gambar_barang/guitar.png',
                'organisasi_id' => 4,
                'quantity' => 2
            ],
            [
                'nama_barang' => 'Mikrotic',
                'harga_satuan' => 7000000,
                'spesifikasi' => 'Mikrotik RB750gr3',
                'gambar' => 'gambar_barang/guitar.png',
                'organisasi_id' => 5,
                'quantity' => 2
            ],
            [
                'nama_barang' => 'Arduino',
                'harga_satuan' => 7000000,
                'spesifikasi' => 'Arduino Uno untuk proyek sederhana',
                'gambar' => 'gambar_barang/guitar.png',
                'organisasi_id' => 5,
                'quantity' => 2
            ],
            [
                'nama_barang' => 'Hardiks Eksternal',
                'harga_satuan' => 7000000,
                'spesifikasi' => 'Hardiks Eksternal (Backup Data Penyimpanan )',
                'gambar' => 'gambar_barang/guitar.png',
                'organisasi_id' => 6,
                'quantity' => 2
            ],
            [
                'nama_barang' => 'SSD',
                'harga_satuan' => 7000000,
                'spesifikasi' => 'SSD 512 GB',
                'gambar' => 'gambar_barang/guitar.png',
                'organisasi_id' => 6,
                'quantity' => 2
            ],
            [
                'nama_barang' => 'Guitar',
                'harga_satuan' => 7000000,
                'spesifikasi' => 'Accoustic yamaha',
                'gambar' => 'gambar_barang/guitar.png',
                'organisasi_id' => 7,
                'quantity' => 2
            ],
            [
                'nama_barang' => 'Drum',
                'harga_satuan' => 7000000,
                'spesifikasi' => 'Drum Elektrik Yamaha-125',
                'gambar' => 'gambar_barang/guitar.png',
                'organisasi_id' => 7,
                'quantity' => 2
            ],
            [
                'nama_barang' => 'Bola',
                'harga_satuan' => 7000000,
                'spesifikasi' => 'Fifa World Cup Ball',
                'gambar' => 'gambar_barang/guitar.png',
                'organisasi_id' => 8,
                'quantity' => 2
            ],
            [
                'nama_barang' => 'Jersey Bola',
                'harga_satuan' => 7000000,
                'spesifikasi' => 'Satu set Jersey MU',
                'gambar' => 'gambar_barang/guitar.png',
                'organisasi_id' => 8,
                'quantity' => 2
            ],
            [
                'nama_barang' => 'Tenda',
                'harga_satuan' => 7000000,
                'spesifikasi' => 'Tenda Eiger Shira 1P',
                'gambar' => 'gambar_barang/guitar.png',
                'organisasi_id' => 9,
                'quantity' => 2
            ],
            [
                'nama_barang' => 'Lighting Broadcasting',
                'harga_satuan' => 7000000,
                'spesifikasi' => 'INBEX 100S Lampu Live Streaming',
                'gambar' => 'gambar_barang/guitar.png',
                'organisasi_id' => 10,
                'quantity' => 2
            ],
            [
                'nama_barang' => 'Hadroh',
                'harga_satuan' => 7000000,
                'spesifikasi' => 'Hadroh Shalawatan',
                'gambar' => 'gambar_barang/guitar.png',
                'organisasi_id' => 11,
                'quantity' => 2
            ],
            [
                'nama_barang' => 'Papan Tulis',
                'harga_satuan' => 7000000,
                'spesifikasi' => 'Whiteboard dengan kualitas tinggi',
                'gambar' => 'gambar_barang/guitar.png',
                'organisasi_id' => 12,
                'quantity' => 2
            ],
            [
                'nama_barang' => 'Kabel LAN',
                'harga_satuan' => 7000000,
                'spesifikasi' => 'EYOTA Kabel LAN UTP Cat6 305M',
                'gambar' => 'gambar_barang/guitar.png',
                'organisasi_id' => 13,
                'quantity' => 2
            ],
            [
                'nama_barang' => 'Hard Disk External',
                'harga_satuan' => 7000000,
                'spesifikasi' => 'Toshiba Canvio Basic 1TB',
                'gambar' => 'gambar_barang/guitar.png',
                'organisasi_id' => 13,
                'quantity' => 2
            ],
            [
                'nama_barang' => 'Cooler box',
                'harga_satuan' => 7000000,
                'spesifikasi' => 'Tempat menyimpan makanan ES',
                'gambar' => 'gambar_barang/guitar.png',
                'organisasi_id' => 14,
                'quantity' => 2
            ],
            [
                'nama_barang' => 'Buku Toefl',
                'harga_satuan' => 7000000,
                'spesifikasi' => 'Buku Toefl Hacks + 2000 most Frequenly Used words',
                'gambar' => 'gambar_barang/guitar.png',
                'organisasi_id' => 15,
                'quantity' => 2
            ],
            [
                'nama_barang' => 'Kotak Suara',
                'harga_satuan' => 7000000,
                'spesifikasi' => ' Kotak Pencoblosan KPUM',
                'gambar' => 'gambar_barang/guitar.png',
                'organisasi_id' => 16,
                'quantity' => 2
            ],
        ];

        $lastId = DataBarang::max('id') ?? 0;

        foreach ($items as $index => $item) {
            $nextId = $lastId + $index + 1;

            DataBarang::create([
                'kode_barang' => 'BRG-' . str_pad($nextId, 4, '0', STR_PAD_LEFT),
                'nama_barang' => $item['nama_barang'],
                'gambar' => $item['gambar'],
                'spesifikasi' => $item['spesifikasi'],
                'organisasi_id' => $item['organisasi_id'],
                'quantity' => $item['quantity'],
                'satuan' => 'unit',
                'harga_satuan' => $item['harga_satuan'],
                'harga_total' => $item['harga_satuan'],
            ]);
        }
    }
}
