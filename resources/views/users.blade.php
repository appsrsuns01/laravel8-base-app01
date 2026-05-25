@extends('layouts.app')

@section('title', 'Daftar User')

@section('content')
{{-- <div class="container  mt-5  px-lg-5"> --}}
          
  {{-- <div class="tab-content"> --}}
    {{-- <div class="tab-pane fade in show active" id="docsTabsOverview" role="tabpanel"> --}}
      <div class="row">
          <div class="col-md-12">
            <div class="p-4 my-5 mx-5 bg-white border rounded-3 shadow-sm">
                <div class="container-fluid">
                    <h4>{{ $data['modul_name'] }}</h4>
                    <p class="col-md-8 text-muted">{{ $data['modul_description'] }}</p>
                    <hr class="my-4">
                    
                    <div class="card">
                      <div class="card-body">
                        <div class="row">
                          <div class="col-md-9">
                            <h5 class="card-title">Card title</h5>
                            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                          </div>

                          <div class="col-md-3 d-flex align-items-center justify-content-end">
                            <button type="button" class="btn btn-outline-warning bg-teal-500" data-mdb-ripple-color="dark" data-mdb-ripple-init>Tambah User</button>
                          </div>

                        </div>

                        <div class="table-responsive">
                        <table class="table table-bordered align-middle text-nowrap">
                          <thead class="table-light border-orange-900">
                            <tr>
                              <th>Nama</th>
                              <th>Email</th>
                              <th>Roles</th>
                              <th class="text-center" style="width: 10%;">Aksi</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td>John Doe</td>
                              <td>john.doe@example.com</td>
                              <td>Admin</td>
                              <td class="text-center">
                                <button type="button" class="btn btn-sm btn-outline-primary" data-mdb-ripple-color="dark" data-mdb-ripple-init>Edit</button>
                                <button type="button" class="btn btn-sm btn-outline-danger" data-mdb-ripple-color="dark" data-mdb-ripple-init>Hapus</button>
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      
                      </div>
                    </div>

                    {{-- <button type="button" id="showAlertSuccess" class="btn btn-success m-1" data-mdb-ripple-init >Success</button> --}}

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
    console.log("Halaman Daftar User Berhasil Dimuat!");
</script>
@endpush