@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">Dashboard - Login sebagai {{ Auth::user()->role->name }}</div>
        <div class="card-body">
            <h4>Selamat Datang, {{ Auth::user()->name }}!</h4>

            @if(Auth::user()->role->slug == 'admin')
                <div class="alert alert-info">
                    <strong>Info Admin:</strong> Anda punya akses ke menu Manajemen User.
                </div>
                <button class="btn btn-danger">Hapus Data (Hanya Admin)</button>
            @else
                <div class="alert alert-warning">
                    <strong>Info User:</strong> Anda hanya bisa melihat data.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection