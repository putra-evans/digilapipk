@extends('halaman-utama/main')

@section('content')
@include('halaman-utama/templates/header')

<style>
#pageLoader {
    position: fixed;
    inset: 0;
    background: rgba(255,255,255,0.8);
    backdrop-filter: blur(3px);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
    transition: opacity 0.3s ease;
}

#pageLoader.hidden {
    opacity: 0;
    visibility: hidden;
}
</style>
{{-- LOADING OVERLAY --}}
<div id="pageLoader">
    <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
        <span class="visually-hidden">Loading...</span>
    </div>
</div>

<main id="main">
    <!-- ======= Featured Services Section ======= -->
    <section id="featured-services" class="featured-services position-relative">
        <div class="container d-flex flex-column align-items-center position-relative pt-lg-5 pb-lg-5" data-aos="zoom-out">
            <div class="s003">
                <form action="#" method="GET">
                    @csrf
                    <div class="inner-form">
                        <div class="input-field first-wrap">
                            <div class="input-select ">
                                <select data-trigger="" class="form-select " name="bidang" id="bidang">
                                    <option value="">Semua type</option>
                                    <option value="Programmer">Programmer</option>
                                    <option value="Desainer">Desainer</option>
                                    <option value="Jasa">Jasa</option>
                                    <option value="Operator">Operator</option>
                                    <option value="Teknisi">Teknisi</option>
                                    <option value="Pendidik">Pendidik</option>
                                    <option value="Pegawai">Pegawai</option>
                                    <option value="Supir">Supir</option>
                                    <option value="Animator">Animator</option>
                                    <option value="Apoteker">Apoteker</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                        </div>
                        <div class="input-field second-wrap">
                            <input id="search" type="text" name="judul" placeholder="Cari lowongan pekerjaan.." />
                        </div>
                    </div>
                </form>
            </div>
            {{-- <div id="searchInfo" class="mt-3 text-center fw-semibold text-primary"></div> --}}
            <div id="searchInfo" class="mt-3 text-center"></div>
        </div>
        <div class="container">
            <div class="section-header">
                <br><br><br><br>
                <h3 class="lowongan">Daftar Lowongan Pekerjaan</h3>
                <p>Temukan Informasi Lowongan Pekerjaan dan Peluang Karir disini</p>
            </div>
            <br><br>
            {{-- <div class="row gy-4">
            </div> --}}
            <div class="row g-4" id="cardContainer"></div>
            <div id="pagination" class="mt-4 text-center"></div>

        </div>
    </section><!-- End Featured Services Section -->
</main>

@include('halaman-utama/templates/footer')
@endsection

@push('js')
<script>

    function showLoader() {
        $('#pageLoader').removeClass('hidden');
    }

    function hideLoader() {
        $('#pageLoader').addClass('hidden');
    }

    function updateSearchInfo() {
        let text = '';

        if (search && bidang) {
            text = `🔎 Menampilkan hasil untuk "<strong>${search}</strong>" pada kategori "<strong>${bidang}</strong>"`;
        }
        else if (search) {
            text = `🔎 Menampilkan hasil pencarian: "<strong>${search}</strong>"`;
        }
        else if (bidang) {
            text = `🔎 Menampilkan kategori: "<strong>${bidang}</strong>"`;
        }

        // Jika ada filter aktif, tampilkan tombol reset
        if (search || bidang) {
            text += `
                <div class="mt-3">
                    <button id="resetFilter" class="btn btn-outline-secondary btn-sm px-4">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Reset Filter
                    </button>
                </div>
            `;
        }

        $('#searchInfo').html(text);
    }
    $(document).on('click', '#resetFilter', function () {

        // Kosongkan variable
        search = '';
        bidang = '';

        // Reset input form
        $('#search').val('');
        $('#bidang').val('');

        // Reload data dari awal
        loadData(1);

    });
    const Url = "{{ route('get_job') }}";
    let currentPage = 1;
    let search = '';
    let bidang = '';
    let sortBy = 'created_at';
    let sortDir = 'desc';

    function loadData(page = 1) {
        currentPage = page;
        showLoader();
        $.ajax({
            url: Url,
            type: 'GET',
            data: {
                page: page,
                search: search,
                bidang: bidang,
                sort_by: sortBy,
                sort_dir: sortDir
            },
            success: function (response) {

                console.log('RESPONSE', response);

                renderCards(response.data);
                renderPagination(response);
                updateSearchInfo();
            },
            complete: function () {
            hideLoader(); // 🔥 sembunyikan loader setelah selesai
        }
        });
    }

    function renderCards(data) {
    let html = '';

    if (data.length === 0) {
        html = `
        <div class="col-12 text-center text-muted py-5">
            <i class="bi bi-search fs-1 d-block mb-3"></i>
            Lowongan tidak ditemukan
        </div>
        `;
    } else {

        $.each(data, function (index, item) {

            // Format tanggal
            const tglBuka  = new Date(item.tgl_buka).toLocaleDateString('id-ID');
            const tglTutup = new Date(item.tgl_tutup).toLocaleDateString('id-ID');

            // Badge Verifikasi
            let badgeVerifikasi = '';
            if (item.verifikasi == 1) {
                badgeVerifikasi = `
                    <span class="badge bg-success">
                        <i class="bi bi-check-circle me-1"></i> Terverifikasi
                    </span>
                `;
            } else if (item.verifikasi == 2) {
                badgeVerifikasi = `
                    <span class="badge bg-danger">
                        Ditolak
                    </span>
                `;
            } else {
                badgeVerifikasi = `
                    <span class="badge bg-warning text-dark">
                        <i class="bi bi-arrow-repeat me-1"></i> Pending
                    </span>
                `;
            }

            html += `
            <div class="col-xl-4 col-md-6 mb-4 d-flex">
                <div class="card shadow-sm border-0 w-100 hover-card position-relative">

                    <div class="position-relative">
                        <img src="${item.foto_url}"
                             class="card-img-top"
                             style="height:220px; object-fit:cover;"
                             alt="${item.judul_lowongan}">

                        <div class="position-absolute top-0 end-0 m-2">
                            ${badgeVerifikasi}
                        </div>
                    </div>

                    <div class="card-body d-flex flex-column">

                        <h5 class="fw-bold text-truncate mb-2">
                            ${item.judul_lowongan}
                        </h5>

                        <p class="text-muted mb-1 fw-semibold">
                            <i class="bi bi-building me-1"></i>
                            ${item.perusahaan ?? '-'}
                        </p>
                        <p class="text-muted mb-1 fw-semibold">
                            <i class="bi bi-briefcase-fill me-1"></i>
                            ${item.bidang ?? '-'}
                        </p>

                        <p class="text-muted mb-1">
                            <i class="bi bi-geo-alt me-1"></i>
                            ${item.lokasi ?? '-'}
                        </p>

                        <p class="text-muted mb-2">
                            <i class="bi bi-clock me-1"></i>
                            ${tglBuka} - ${tglTutup}
                        </p>

                        <div class="fw-semibold text-primary mb-3">
                            Estimasi gaji: ${item.salary ?? '-'}
                        </div>

                        <a href="/detail-informasi-lowongan/${item.id_informasi_lowongan}"
                           class="btn btn-primary mt-auto w-100">
                           Lihat Detail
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
    $('#bidang').on('change', function () {
        bidang = $(this).val();
        loadData(1);
    });

    // //////////////////////////////////////////////////////
    // // ↕ SORT
    // //////////////////////////////////////////////////////
    // $('#sortBy').on('change', function () {
    //     sortBy = $(this).val();
    //     loadData(1);
    // });

    // //////////////////////////////////////////////////////
    // // 🔄 AUTO RELOAD (tanpa reset page)
    // //////////////////////////////////////////////////////
    // setInterval(function () {
    //     loadData(currentPage);
    // }, 10000);

    //////////////////////////////////////////////////////
    // 🚀 FIRST LOAD
    //////////////////////////////////////////////////////
    $(document).ready(function () {
        loadData();
    });

</script>
@endpush
