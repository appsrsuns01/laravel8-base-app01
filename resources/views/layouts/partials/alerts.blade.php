
{{-- @if(session('success'))
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <strong>Berhasil!</strong> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif --}}

@if(session('error'))
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong>Gagal!</strong> {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

@if ($errors->any())
  <div class="alert alert-warning">
    <ul class="mb-0">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif


@if(session('success'))
  <div
    id="alert-success"
    class="alert alert-success alert-dismissible fade show"
    data-mdb-alert-init
    role="alert"
    data-mdb-color="success"
    data-mdb-position="top-right"
    data-mdb-stacking="true"
    data-mdb-width="535px"
    data-mdb-append-to-body="true"
    data-mdb-hidden="true"
    data-mdb-autohide="true"
    data-mdb-delay="2000"
  >
    <strong>Berhasil!</strong> {{ session('success') }}
    <button type="button" class="btn-close" data-mdb-dismiss="alert" aria-label="Close"></button>

  </div>
  <script>console.log("Alert berhasil ditampilkan!")</script>
@endif