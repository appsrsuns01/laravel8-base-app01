<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AssetController extends Controller
{
  public function index()
  {
    // Contoh data untuk mencoba Helper
    $data = [
      'modul_name' => 'Modul Manajemen Asset',
      'modul_description' => 'Kelola semua aset perusahaan. (Lorem ipsum dolor sit amet consectetur adipisicing elit.)',
    ];

    // Mencoba memicu alert sukses (opsional)
    $this->alertSuccess('Selamat Datang di Halaman Daftar Aset!');

    return view('assets', compact('data'));
  }
}

