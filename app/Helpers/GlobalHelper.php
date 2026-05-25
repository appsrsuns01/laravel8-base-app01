<?php

if (!function_exists('format_rupiah')) {
  function format_rupiah($angka) {
    return "Rp " . number_format($angka, 2, ',', '.');
  }
}

if (!function_exists('tgl_indo')) {
  function tgl_indo($tanggal) {
    $bulan = [
      1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
      'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $pecahkan = explode('-', date('Y-m-d', strtotime($tanggal)));
    return $pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
  }
}

