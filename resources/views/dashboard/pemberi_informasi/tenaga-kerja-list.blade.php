@extends('dashboard/main')

@section('container')
@include('dashboard/templates/header')
@include('dashboard/templates/sidebar')

<main id="main" class="main">
    <style>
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

    </style>
    {{-- LOADING OVERLAY --}}
    <div id="pageLoader">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>
    <div class="pagetitle">
        <h1>Struktur tenaga kerja</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                <li class="breadcrumb-item active">Struktur tenaga kerja</li>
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
                <div class="col-md-4 mb-2">
                    <input type="text" id="search" class="form-control" placeholder="Cari nama / email...">
                </div>

                <div class="col-md-3 mb-2">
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
                </div>
            </div>

            <div class="row g-4" id="cardContainer"></div>
            <div id="pagination" class="mt-4 text-center"></div>
        </div>
    </section>
</main><!-- End #main -->

@include('dashboard/templates/footer')
@push('js')
<script>
    // LOADING
    window.onload = function() {
        const loader = document.getElementById("pageLoader");
        if (loader) {
            loader.style.display = "none";
        }
    };


    const Url = "{{ route('tenaga-kerja.data') }}";
    let currentPage = 1;
    let search = '';
    let jurusan = '';
    let sortBy = 'created_at';
    let sortDir = 'desc';

    function loadData(page = 1) {
        currentPage = page;
        $.ajax({
            url: Url,
            type: 'GET',
            data: {
                page: page,
                search: search,
                jurusan: jurusan,
                sort_by: sortBy,
                sort_dir: sortDir
            },
            success: function (response) {
                renderCards(response.data);
                renderPagination(response);
            }
        });
    }

    function renderCards(data) {
        let html = '';

        if (data.length === 0) {
            html = `
            <div class="col-12 text-center text-muted py-5">
                Data tidak ditemukan
            </div>
        `;
        } else {

            $.each(data, function (index, item) {

                html += `
            <div class="col-xl-3 col-lg-4 col-md-6 col-12">
                <div class="card h-100 shadow-sm border-0 hover-card">

                    <div class="card-body text-center">

                        <img src="${item.foto_url}"
                             alt="Profile"
                             class="rounded-circle mb-3"
                             width="110"
                             height="110"
                             style="object-fit: cover;">


                        <h5 class="fw-bold mb-1 text-truncate">
                            ${item.nama_lengkap ?? '-'}
                        </h5>

                        <h5 class="fw-bold mb-1 text-truncate">
                            ${item.pendidikan_terakhir ?? '-'}
                        </h5>

                        <p class="text-muted small mb-3 text-truncate">
                            ${item.keterampilan ?? '-'}
                        </p>

                        <a href="/profil-tenaga-kerja/${item.email_pk}"
                           class="btn btn-primary btn-sm rounded w-100">
                           Lihat Tenaga Kerja
                        </a>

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
    //////////////////////////////////////////////////////
    // 🔎 SEARCH (Debounce biar tidak spam query)
    //////////////////////////////////////////////////////
    let debounce;
    $('#search').on('keyup', function () {
        clearTimeout(debounce);
        let value = $(this).val();

        debounce = setTimeout(function () {
            search = value;
            loadData(1);
        }, 500);
    });

    //////////////////////////////////////////////////////
    // 🎯 FILTER
    //////////////////////////////////////////////////////
    $('#filterJurusan').on('change', function () {
        jurusan = $(this).val();
        loadData(1);
    });

    //////////////////////////////////////////////////////
    // ↕ SORT
    //////////////////////////////////////////////////////
    $('#sortBy').on('change', function () {
        sortBy = $(this).val();
        loadData(1);
    });

    //////////////////////////////////////////////////////
    // 🔄 AUTO RELOAD (tanpa reset page)
    //////////////////////////////////////////////////////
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
