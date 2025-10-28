<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    // Halaman utama
    public function home()
    {
        return view('home', [
            'title' => 'Beranda'
        ]);
    }

    // Halaman pengajuan pinjaman
    public function apply()
    {
        return view('apply', [
            'title' => 'Ajukan Pinjaman'
        ]);
    }

    // Halaman status pengajuan
    public function status()
    {
        // Data dummy sementara (bisa diganti database nanti)
        $pengajuan = [
            ['nama' => 'Budi Santoso', 'jumlah' => 5000000, 'status' => 'Menunggu'],
            ['nama' => 'Rina Dewi', 'jumlah' => 3000000, 'status' => 'Disetujui']
        ];

        return view('status', [
            'title' => 'Status Pengajuan',
            'pengajuan' => $pengajuan
        ]);
    }

    // Halaman FAQ
    public function faq()
    {
        return view('faq', [
            'title' => 'FAQ'
        ]);
    }

    // Halaman kontak
    public function contact()
    {
        return view('contact', [
            'title' => 'Kontak Kami'
        ]);
    }
}
