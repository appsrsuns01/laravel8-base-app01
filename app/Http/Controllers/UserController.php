<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
  public function index()
  {
    // Contoh data untuk mencoba Helper
    $data = [
      'modul_name' => 'Modul Manajemen User',
      'modul_description' => 'Kelola user dan role yang diberikan. (Lorem ipsum dolor sit amet consectetur adipisicing elit.)',
    ];

    // Mencoba memicu alert sukses (opsional)
    $this->alertSuccess('Selamat Datang di Halaman Daftar User!');

    return view('users', compact('data'));
  }
}

