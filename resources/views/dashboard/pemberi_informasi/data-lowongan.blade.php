@extends('dashboard/main')

@section('container')
@include('dashboard/templates/header')
@include('dashboard/templates/sidebar')
<style>
    .job-card {
        background: #fff;
        border-radius: 14px;
        padding: 25px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.06);
        transition: 0.3s;
        height: 100%;
    }

    .job-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
    }

    .job-image {
        display: flex;
        justify-content: center;
        margin-bottom: 15px;
    }

    .job-image img {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #f3f6fa;
    }

    .job-title {
        font-weight: 600;
        text-align: center;
        margin-bottom: 10px;
    }

    .job-applicant {
        text-align: center;
        margin-bottom: 15px;
    }

    .job-applicant .jumlah {
        font-weight: 700;
        color: #16a34a;
        font-size: 18px;
    }

    .job-applicant .label {
        color: #6b7280;
        font-size: 14px;
    }

    .job-actions {
        margin-bottom: 15px;
    }

    .status-badge {
        text-align: center;
        font-size: 14px;
        font-weight: 500;
    }

    .status-badge.approved {
        color: #16a34a;
    }

    .status-badge.rejected {
        color: #dc2626;
    }

    .status-badge.pending {
        color: #f59e0b;
    }
    #pageLoader {
            position: fixed;
            width: 100%;
            height: 100%;
            background: #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
    }
    .job-title{
        font-weight:600;
        text-align:center;
        margin-bottom:10px;

        display:-webkit-box;
        -webkit-line-clamp:2;
        -webkit-box-orient:vertical;

        overflow:hidden;
        text-overflow:ellipsis;
        min-height:48px;
    }

</style>
    {{-- LOADING OVERLAY --}}
    <div id="pageLoader">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>
<main id="main" class="main">

    <div class="pagetitle">
        <h1>Data Lowongan yang telah dibuat</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                <li class="breadcrumb-item active">Data lowongan</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    @if (session('success'))
    <div class="alert alert-primary">
        {{ session('success') }}
    </div>
    @endif

    <section class="section profile">
        <div class="row">
            <div class="row mb-4">
                <div class="col-md-6 mb-2">
                    <input type="text" id="search" class="form-control" placeholder="Cari berdasarkan nama pekerjaan...">
                </div>

                {{-- <div class="col-md-3 mb-2">
                    <select id="filterJurusan" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="Bekerja">Bekerja</option>
                        <option value="Belum Bekerja">Belum Bekerja</option>
                    </select>
                </div>

                <div class="col-md-3 mb-2">
                    <select id="sortBy" class="form-select">
                        <option value="created_at">Terbaru</option>
                        <option value="nama_lengkap">Nama Lengkap</option>
                        <option value="email_pk">Email</option>
                    </select>
                </div> --}}
            </div>
            <div class="row g-4" id="cardContainer"></div>
            <div id="pagination" class="mt-4 text-center"></div>
        </div>
    </section>

</main>

@include('dashboard/templates/footer')
@push('js')
<script>
    // LOADING
    window.onload = function () {
        const loader = document.getElementById("pageLoader");
        if (loader) {
            loader.style.display = "none";
        }
    };


    const Url = "{{ route('lowongan-kerja.data') }}";
    let currentPage = 1;
    // let search = '';
    // let jurusan = '';
    // let sortBy = 'created_at';
    // let sortDir = 'desc';

    function loadData(page = 1) {
        currentPage = page;
        $.ajax({
            url: Url,
            type: 'GET',
            data: {
                page: page,
                // search: search,
                // jurusan: jurusan,
                // sort_by: sortBy,
                // sort_dir: sortDir
            },
            success: function (response) {
                console.log('hasil api', response);
                renderCards(response.data);
                renderPagination(response);
            },
            error: function (xhr) {
                console.log("ERROR AJAX");
                console.log(xhr.responseText);

            }
        });
    }

    function renderCards(data) {

        let html = '';

        if (data.length === 0) {

            html = `
        <div class="col-12 text-center text-muted py-5">
            <i class="bi bi-inbox fs-1 d-block mb-3"></i>
            Belum ada lowongan
        </div>
        `;

        } else {

            $.each(data, function (index, item) {

                let status = '';

                if (item.verifikasi == 1) {

                    status = `
                <div class="status-badge approved">
                    <i class="bi bi-check-circle"></i> Disetujui Disnaker
                </div>
                `;

                } else if (item.verifikasi == 2) {

                    status = `
                <div class="status-badge rejected">
                    <i class="bi bi-x-circle"></i> Tidak disetujui
                </div>
                `;

                } else {

                    status = `
                <div class="status-badge pending">
                    <i class="bi bi-clock"></i> Menunggu Verifikasi
                </div>
                `;
                }

                html += `

            <div class="col-xl-4 col-lg-4 col-md-6 col-12 mb-4">

                <div class="job-card">

                    <div class="job-image">
                        <img src="${item.foto_url}">
                    </div>

                    <div class="job-body">

                        <h5 class="job-title" title="${item.judul_lowongan ?? '-'}">
                            ${item.judul_lowongan ?? '-'}
                        </h5>

                        <div class="job-applicant">
                            <span class="jumlah">${item.jumlah_pelamar ?? 0}</span>
                            <span class="label">Pendaftar</span>
                        </div>

                        <div class="job-actions">

                            <a href="/lengkapi-data-lowongan/${item.id_informasi_lowongan}"
                            class="btn btn-outline-primary btn-sm w-100 mb-2">
                            Lengkapi Data
                            </a>

                            <a href="/detail-pendaftar/${item.id_informasi_lowongan}"
                            class="btn btn-primary btn-sm w-100">
                            Lihat Detail Pendaftar
                            </a>

                        </div>

                        ${status}

                    </div>

                </div>

            </div>

            `;
            });

        }

        $('#cardContainer').html(html);
    }

    function renderPagination(meta) {
        if (meta.last_page <= 1) {
            $('#pagination').html('');
            return;
        }
        let current = meta.current_page;
        let last = meta.last_page;
        let delta = 2; // jumlah halaman kiri-kanan
        let html = '<nav><ul class="pagination justify-content-center flex-wrap">';
        // Tombol Previous
        html += `
                    <li class="page-item ${current === 1 ? 'disabled' : ''}">
                        <a class="page-link" href="javascript:void(0)" onclick="loadData(${current - 1})">
                            &laquo;
                        </a>
                    </li>
                `;

        // Halaman pertama
        if (current > delta + 1) {
            html += `
                        <li class="page-item">
                            <a class="page-link" onclick="loadData(1)">1</a>
                        </li>
                    `;
            html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
        }

        // Range halaman sekitar current
        for (let i = Math.max(1, current - delta); i <= Math.min(last, current + delta); i++) {
            html += `
                        <li class="page-item ${i === current ? 'active' : ''}">
                            <a class="page-link" onclick="loadData(${i})">${i}</a>
                        </li>
                    `;
        }

        // Halaman terakhir
        if (current < last - delta) {
            html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
            html += `
                        <li class="page-item">
                            <a class="page-link" onclick="loadData(${last})">${last}</a>
                        </li>
                    `;
        }

        // Tombol Next
        html += `
                    <li class="page-item ${current === last ? 'disabled' : ''}">
                        <a class="page-link" href="javascript:void(0)" onclick="loadData(${current + 1})">
                            &raquo;
                        </a>
                    </li>
                `;

        html += '</ul></nav>';

        $('#pagination').html(html);
    }
    // //////////////////////////////////////////////////////
    // // 🔎 SEARCH (Debounce biar tidak spam query)
    // //////////////////////////////////////////////////////
    let debounce;
    $('#search').on('keyup', function () {
        clearTimeout(debounce);
        let value = $(this).val();

        debounce = setTimeout(function () {
            search = value;
            loadData(1);
        }, 500);
    });

    // //////////////////////////////////////////////////////
    // // 🎯 FILTER
    // //////////////////////////////////////////////////////
    $('#filterJurusan').on('change', function () {
        jurusan = $(this).val();
        loadData(1);
    });

    // //////////////////////////////////////////////////////
    // // ↕ SORT
    // //////////////////////////////////////////////////////
    $('#sortBy').on('change', function () {
        sortBy = $(this).val();
        loadData(1);
    });

    // //////////////////////////////////////////////////////
    // // 🔄 AUTO RELOAD (tanpa reset page)
    // //////////////////////////////////////////////////////
    setInterval(function () {
        loadData(currentPage);
    }, 10000);

    //////////////////////////////////////////////////////
    // 🚀 FIRST LOAD
    //////////////////////////////////////////////////////
    $(document).ready(function () {
        loadData();
    });

</script>
@endpush
@endsection
