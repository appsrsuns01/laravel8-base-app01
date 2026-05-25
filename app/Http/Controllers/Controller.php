<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
  use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

  // Fungsi standar untuk alert sukses (bisa dipanggil di semua controller)
  public function alertSuccess($message = 'Data berhasil disimpan')
  {
    return session()->flash('success', $message);
  }

  public function alertError($message = 'Terjadi kesalahan sistem')
  {
    return session()->flash('error', $message);
  }
}