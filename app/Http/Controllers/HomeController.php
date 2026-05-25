<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
  public function index()
  {
    // Contoh data untuk mencoba Helper
    $data = [
      'nama_project' => 'Base Template Laravel 8',
      'status'       => 'Active',
      'saldo_dummy'  => 1500000.352,
      'tanggal'      => date('Y-m-d'),
      'fitur'        => [
        'Laravel 8 & PHP 7.4.6 Compatible',
        'Bootstrap 5 (Inline CDN)',
        'Shared Hosting Structure Ready',
        'Global Helpers (Rupiah & Tanggal Indo)',
        'Base Controller Logic'
      ]
    ];

    // Mencoba memicu alert sukses (opsional)
    $this->alertSuccess('Selamat Datang di Halaman Utama Project!');

    return view('home', compact('data'));
  }
}