@extends('halaman-utama/main')

@section('content')
@include('halaman-utama/templates/header')
<style>
    .job-card {
        border-radius: 12px;
        transition: all 0.25s ease;
        overflow: hidden;
    }

    .job-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
    }

    .job-image {
        height: 180px;
        overflow: hidden;
    }

    .job-image img {
        height: 100%;
        width: 100%;
        object-fit: cover;
        transition: transform 0.4s;
    }

    .job-card:hover img {
        transform: scale(1.05);
    }

    .job-title {
        font-size: 17px;
        line-height: 1.4;
    }

    .job-info {
        display: flex;
        flex-direction: column;
        gap: 3px;
        color: #555;
    }

    .salary {
        color: #0d9bb5;
        font-weight: 600;
        font-size: 15px;
    }

    .badge-verifikasi {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #e8f8f0;
        color: #1c8f5f;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 500;
        width: max-content;
    }

    .badge-verifikasi i {
        font-size: 14px;
    }

    .badge-pending {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #fff3cd;
        color: #856404;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 500;
        width: max-content;
    }

    .pagination {
        gap: 6px;
    }

    .pagination .page-link {
        border-radius: 10px;
        padding: 8px 14px;
        border: 1px solid #e5e7eb;
        color: #2563eb;
        font-weight: 500;
        transition: all .2s ease;
    }

    .pagination .page-item.active .page-link {
        background: #2563eb;
        border-color: #2563eb;
        color: white;
    }

    .pagination .page-link:hover {
        background: #f1f5f9;
        transform: translateY(-1px);
    }

    .pagination .page-item.disabled .page-link {
        opacity: 0.5;
    }

    .pagination .page-link {
        min-width: 40px;
        text-align: center;
    }

    .sidebar .card {
        border-radius: 12px;
        transition: all .2s ease;
    }

    .sidebar .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
    }

    .sidebar .form-control {
        height: 44px;
    }

    .sidebar .input-group-text {
        border-radius: 8px 0 0 8px;
    }

    .sidebar .btn {
        border-radius: 0 8px 8px 0;
    }

</style>
<!-- ======= Breadcrumbs ======= -->
<div class="breadcrumbs">
    <div class="container">

        <div class="d-flex justify-content-between align-items-center">
            <h2>Lowongan Pekerjaan</h2>
            <ol>
                <li><a href="/">Home</a></li>
                <li>Lowongan Pekerjaan</li>
            </ol>
        </div>

    </div>
</div><!-- End Breadcrumbs -->

<section id="blog" class="blog">
    <div class="container" data-aos="fade-up">

        <div class="row g-5">

            <div class="col-lg-4">

                <div class="sidebar">

                    <!-- SEARCH LOWONGAN -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">

                            <h5 class="fw-bold mb-3">
                                <i class="bi bi-search me-2 text-primary"></i>
                                Cari Lowongan
                            </h5>

                            <form action="/searching-lowongan" method="get">

                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0">
                                        <i class="bi bi-briefcase"></i>
                                    </span>

                                    <input type="text" class="form-control border-0 bg-light"
                                        placeholder="Cari posisi pekerjaan..." name="lowongan"
                                        value="{{ session('lowongan') }}">

                                    <button class="btn btn-primary">
                                        <i class="bi bi-search"></i>
                                    </button>
                                </div>

                            </form>

                        </div>
                    </div>


                    <!-- SEARCH LOKASI -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">

                            <h5 class="fw-bold mb-3">
                                <i class="bi bi-geo-alt me-2 text-danger"></i>
                                Cari Berdasarkan Lokasi
                            </h5>

                            <form action="/searching-lokasi" method="get">

                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0">
                                        <i class="bi bi-pin-map"></i>
                                    </span>

                                    <input type="text" class="form-control border-0 bg-light"
                                        placeholder="Kota atau daerah" name="lokasi" value="{{ session('lokasi') }}">

                                    <button class="btn btn-primary">
                                        <i class="bi bi-search"></i>
                                    </button>

                                </div>

                            </form>

                        </div>
                    </div>


                    <!-- FILTER KATEGORI -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">

                            <h5 class="fw-bold mb-3">
                                <i class="bi bi-filter-circle me-2 text-success"></i>
                                Filter Kategori
                            </h5>

                            <form action="/search-bidang">

                                <select class="form-select" name="bidang" onchange="this.form.submit()">

                                    <option value="">Semua Kategori</option>

                                    <option value="Programmer"
                                        {{ session('bidang') == 'Programmer' ? 'selected' : '' }}>Programmer</option>

                                    <option value="Desainer" {{ session('bidang') == 'Desainer' ? 'selected' : '' }}>
                                        Desainer</option>

                                    <option value="Jasa" {{ session('bidang') == 'Jasa' ? 'selected' : '' }}>Jasa
                                    </option>

                                    <option value="Operator" {{ session('bidang') == 'Operator' ? 'selected' : '' }}>
                                        Operator</option>

                                    <option value="Teknisi" {{ session('bidang') == 'Teknisi' ? 'selected' : '' }}>
                                        Teknisi</option>

                                    <option value="Pendidik" {{ session('bidang') == 'Pendidik' ? 'selected' : '' }}>
                                        Pendidik</option>

                                    <option value="Pegawai" {{ session('bidang') == 'Pegawai' ? 'selected' : '' }}>
                                        Pegawai</option>

                                    <option value="Supir" {{ session('bidang') == 'Supir' ? 'selected' : '' }}>Supir
                                    </option>

                                    <option value="Animator" {{ session('bidang') == 'Animator' ? 'selected' : '' }}>
                                        Animator</option>

                                    <option value="Apoteker" {{ session('bidang') == 'Apoteker' ? 'selected' : '' }}>
                                        Apoteker</option>

                                    <option value="Lainnya" {{ session('bidang') == 'Lainnya' ? 'selected' : '' }}>
                                        Lainnya</option>

                                </select>

                            </form>

                        </div>

                    </div>
                    <div class="card border-0 shadow-sm mt-4">
                        <div class="card-body text-center">
                            <a href="/lowongan-home" class="btn btn-outline-secondary w-100">
                                <i class="bi bi-arrow-clockwise me-2"></i>
                                Reset Filter
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-8">
                <div class="row g-4">
                    @foreach($data as $item)
                    <div class="col-12 col-sm-6 col-md-6">
                        <div class="card job-card h-100 border-0 shadow-sm">
                            <div class="job-image">
                                <img src="{{
                                    file_exists(public_path('storage/informasi-lowongan/'.$item->foto_lowongan))
                                    ? Storage::url('public/informasi-lowongan/'.$item->foto_lowongan)
                                    : Storage::url('public/informasi-lowongan/default/default.jpg')
                                }}" alt="" class="card-img-top">
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="fw-bold job-title">
                                    <a href="/detail-informasi-lowongan/{{$item->id_informasi_lowongan}}"
                                        class="text-dark text-decoration-none">
                                        {{mb_strimwidth($item->judul_lowongan,0,55,"...")}}
                                    </a>
                                </h5>
                                <p class="text-muted small mb-2">
                                    {{$item->name}}
                                </p>
                                <div class="job-info small mb-2">
                                    <div>
                                        <i class="bi bi-geo-alt text-primary"></i>
                                        {{mb_strimwidth($item->lokasi,0,35,"...")}}
                                    </div>
                                    <div>
                                        <i class="bi bi-clock text-primary"></i>
                                        {{date('d/m/Y', strtotime($item->tgl_buka))}}
                                    </div>
                                </div>

                                <div class="salary mb-2">
                                    Rp {{$item->salary}}
                                </div>

                                @if($item->verifikasi == 1)
                                <span class="badge-verifikasi mb-2">
                                    <i class="bi bi-patch-check-fill"></i>
                                    Terverifikasi Disnaker
                                </span>
                                @else
                                <span class="badge-pending mb-2">
                                    <i class="bi bi-clock-history"></i>
                                    Belum diverifikasi
                                </span>
                                @endif

                                <a href="/detail-informasi-lowongan/{{$item->id_informasi_lowongan}}"
                                    class="btn btn-primary mt-auto w-100">
                                    Selengkapnya
                                </a>

                            </div>

                        </div>

                    </div>
                    @endforeach

                </div>

                {{-- PAGINATION --}}
                <div class="d-flex justify-content-between align-items-center flex-wrap mt-4">
                    <div>
                        {{ $data->onEachSide(1)->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
</section>
<div id="visitorModal" class="modal fade" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content modal-content_survey">

            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">
                    Penilaian Website
                </h5>
                <button type="button" class="btn-close close-btn_survey" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <p id="modalMessage"></p>

                <iframe id="resultIframe" style="width:100%; height:500px; border:none; display:none;">
                </iframe>

            </div>

        </div>
    </div>
</div>

</main><!-- End #main -->

@include('halaman-utama/templates/footer')
@endsection
@push('js')
<script>
    document.addEventListener("DOMContentLoaded", function () {

        const modalElement = document.getElementById('visitorModal');
        const modalTitle = document.getElementById('modalTitle');
        const modalMessage = document.getElementById('modalMessage');
        const resultIframe = document.getElementById('resultIframe');

        const myModal = new bootstrap.Modal(modalElement);

        function mulai_survey() {

            resultIframe.style.display = "none";

            modalTitle.textContent = "Berikan Penilaian Terbaik Anda...";
            modalMessage.style.display = "none";

            // MASUKKAN LINK SURVEY DI SINI
            resultIframe.src =
                "https://surveidigital.spbe.go.id/embed/survey/eyJzdXJ2ZXlfaWQiOjIsInNlcnZpY2VfaWQiOjIyNCwiaG9zdCI6Imh0dHBzOi8vZGlnaWxhcGlway5zdW1iYXJwcm92LmdvLmlkLyxodHRwOi8vMTI3LjAuMC4xOjgwMDAvIiwia2V5IjoibDNPWUxtQkcifQ==/embed/view/";

            resultIframe.style.display = "block";

            myModal.show();

        }

        // tampil otomatis setelah 10 detik
        if (!localStorage.getItem("modalShown")) {

            setTimeout(function () {

                mulai_survey();

                localStorage.setItem("modalShown", "true");

            }, 10000);

        }

    });

</script>
@endpush
