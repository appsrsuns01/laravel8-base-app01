@extends('layouts.app')

@section('title', 'Halaman Utama')

@section('content')
{{-- <div class="container  mt-5  px-lg-5"> --}}
          
  {{-- <div class="tab-content"> --}}
    {{-- <div class="tab-pane fade in show active" id="docsTabsOverview" role="tabpanel"> --}}
      <div class="row">
          <div class="col-md-12">
            <div class="p-4 my-5 mx-5 bg-white border rounded-3 shadow-sm">
                <div class="container-fluid py-5">
                    <h1 class="display-5 fw-bold text-primary">{{ $data['nama_project'] }}</h1>
                    <p class="col-md-8 fs-4 text-muted">Templat dasar untuk pengembangan aplikasi cepat di shared hosting.</p>
                    <hr class="my-4">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h4>Testing Helpers:</h4>
                            <ul class="list-group">
                                <li class="list-group-item">
                                    <strong>Format Rupiah:</strong> {{ format_rupiah($data['saldo_dummy']) }}
                                </li>
                                <li class="list-group-item">
                                    <strong>Tanggal Indo:</strong> {{ tgl_indo($data['tanggal']) }}
                                </li>
                                <li class="list-group-item">
                                    <strong>Status:</strong> <span class="badge bg-success">{{ $data['status'] }}</span>
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h4>Fitur Base Project:</h4>
                            <ul>
                                @foreach($data['fitur'] as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <button class="btn btn-primary btn-lg mt-4" type="button">Mulai Project Baru</button>
                    <button type="button" id="showAlertSuccess" class="btn btn-success m-1" data-mdb-ripple-init >Success</button>
                </div>
            </div>
            
          </div>
      </div>
    {{-- </div> --}}
  {{-- </div> --}}
  
{{-- </div> --}}

@endsection

@push('scripts')
<script>
    console.log("Halaman Home Berhasil Dimuat!");

    // TESTING click Button for showing Alerts element
    
    // mdb.Alert.getInstance(document.getElementById('alert-success')).show();
    document.getElementById('showAlertSuccess').addEventListener('click', function() {
      // cara ini bisa show berkali-kali tanpa harus refresh halaman
      mdb.Alert.getInstance(document.getElementById('alert-success')).show();

      // // cara ini cuma sekali show, setelah itu kalau mau show lagi harus refresh halaman
      // document.getElementById('alert-success').classList.add('show');
    });
    
</script>
@endpush