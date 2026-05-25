<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RoleController extends Controller
{
  public function index()
  {
    // Contoh data untuk mencoba Helper
    $data = [
      'modul_name' => 'Modul Manajemen Role',
      'modul_description' => 'Kelola role yang diberikan kepada user. (Lorem ipsum dolor sit amet consectetur adipisicing elit.)',
    ];

    // Mencoba memicu alert sukses (opsional)
    $this->alertSuccess('Selamat Datang di Halaman Daftar Role!');

    return view('roles', compact('data'));
  }
}

