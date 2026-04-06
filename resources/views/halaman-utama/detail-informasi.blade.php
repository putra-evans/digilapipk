{{-- @extends('halaman-utama/main')

@section('content')
@include('halaman-utama/templates/header')


<div class="breadcrumbs">
    <div class="container">

      <div class="d-flex justify-content-between align-items-center">
        <h2>Detail Informasi Lowongan</h2>
        <ol>
          <li><a href="/">Home</a></li>
          <li>Detail</li>
        </ol>
      </div>

    </div>
  </div>


  <section id="blog" class="blog">
    <div class="container" data-aos="fade-up">

      <div class="row g-5">

        <div class="col-lg-8">

            <div class="post-author align-items-center">
                <img src="{{ Storage::url('public/informasi-lowongan/').$data->foto}}" class="rounded-circle
flex-shrink-0" alt="">
<div>
    <div class="row">
        <div class="col-md-8">
            <h4>{{$data->judul_lowongan}}</h4>
            <h5>{{$data->perusahaan}}</h5>
        </div>
        <div class="col-md-4">
            <div class="btn">
                <a href="/login" class="btn btn-primary">Lamar Lowongan</a>
            </div>
        </div>
    </div>

    <div class="meta-top">
        <ul>
            <li class="d-flex align-items-center"><i class="bi bi-geo-alt"></i> <a href="#">{{$data->lokasi}}</a></li>
            <li class="d-flex align-items-center">
                <i class="bi bi-clock-history"></i>
                <a href="#">{{date('d/m/Y', strtotime($data->created_at))}}</a>
            </li>
        </ul>
    </div>
</div>
</div>

<article class="blog-details">

    <h2 class="title">Deskripsi Lowongan</h2>

    <div class="content deskripsi">
        {!!$data->deskripsi!!}
        <br>
        <h5>Keterampilan</h5>
        <p>{{$data->keterampilan}}</p>
    </div>

    <div class="meta-bottom">
        <i class="bi bi-person-badge-fill"></i>
        <ul class="cats">
            @if($data->pemberi_informasi_id == 4)
            <li><a href="#">By Admin</a></li>
            @else
            <li><a href="#">By Perusahaan</a></li>
            @endif

        </ul>
        @if($data->verifikasi == 1)
        <i class="bi bi-check-circle"></i>
        <ul class="tags">
            <li><a href="#">Terverifikasi Disnaker</a></li>
        </ul>
        @elseif($data->verifikasi == 2)
        <i class="bi bi-x-circle"></i>
        <ul class="tags">
            <li><a href="#">Tidak disetujui</a></li>
        </ul>
        @else
        <i class="bi bi-arrow-counterclockwise"></i>
        <ul class="tags">
            <li><a href="#">Belum diverifikasi</a></li>
        </ul>
        @endif
    </div>

</article>

</div>

<div class="col-lg-4">

    <div class="sidebar">

        <div class="sidebar-item recent-posts">
            <h3 class="sidebar-title">Job Interview</h3>
            <div>
                <div class="post-item mt-3">
                    <i class="bi bi-mortarboard"></i>
                    <div class="judul">
                        <p>Lowongan :</p>
                        <div class="sub-judul">
                            <p>{{$data->judul_lowongan}}</p>
                        </div>
                    </div>
                </div>

                <div class="post-item mt-3">
                    <i class="bi bi-bag-check"></i>
                    <div class="judul">
                        <p>Perusahaan :</p>
                        <div class="sub-judul">
                            <p>{{$data->perusahaan}}</p>
                        </div>
                    </div>
                </div>

                <div class="post-item mt-3">
                    <i class="bi bi-person-gear"></i>
                    <div class="judul">
                        <p>Jurusan :</p>
                        <div class="sub-judul">
                            <p>{{$data->jurusan}}</p>
                        </div>
                    </div>
                </div>

                <div class="post-item mt-3">
                    <i class="bi bi-clock"></i>
                    <div class="judul">
                        <p>Tanggal Publish :</p>
                        <div class="sub-judul">
                            <p>{{date('h/m/Y', strtotime($data->created_at))}}</p>
                        </div>
                    </div>
                </div>

                <div class="post-item mt-3">
                    <i class="bi bi-hourglass-split"></i>
                    <div class="judul">
                        <p>Tanggal Expired :</p>
                        <div class="sub-judul">
                            <p>{{date('h/m/Y', strtotime($data->tgl_tutup))}}</p>
                        </div>
                    </div>
                </div>

                <div class="post-item mt-3">
                    <i class="bi bi-clock"></i>
                    <div class="judul">
                        <p>Update Informasi :</p>
                        <div class="sub-judul">
                            <p>{{date('h/m/Y', strtotime($data->updated_at))}}</p>
                        </div>
                    </div>
                </div>

                <div class="post-item mt-3">
                    <i class="bi bi-geo-alt"></i>
                    <div class="judul">
                        <p>Lokasi :</p>
                        <div class="sub-judul">
                            <p>{{$data->lokasi}}</p>
                        </div>
                    </div>
                </div>

            </div>

        </div>

        <div class="sidebar-item recent-posts">
            <h3 class="sidebar-title">Tentang Pemberi Informasi</h3>

            <div class="mt-3">

                <div class="post-item mt-3">
                    <div>
                        @if($data->pemberi_informasi_id == 13)
                        <h5>By Admin</h5>
                        <p>Pemberi informasi admin Dinas Tenaga Kerja Sumatera Barat</p>
                        @else
                        <h5>{{$item->nama_instansi}}</h5>
                        <p>{!!$item->deskripsi!!}</p>
                        <a href="/login" class="btn-login">Lihat Profil Perusahaan</a>
                        @endif
                    </div>
                </div>

            </div>

        </div>

    </div>

</div>
</div>

</div>
</section>

</main>

@include('halaman-utama/templates/footer')
@endsection --}}

@extends('halaman-utama/main')

@section('content')
@include('halaman-utama/templates/header')

<style>
    .job-card {
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        border: none;
    }

    .badge-soft {
        background: #f1f5f9;
        color: #475569;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
    }

    .badge-success-soft {
        background: #dcfce7;
        color: #16a34a;
    }

    .badge-danger-soft {
        background: #fee2e2;
        color: #dc2626;
    }

    .apply-btn {
        border-radius: 12px;
        font-weight: 600;
    }

    .sticky-box {
        position: sticky;
        top: 20px;
    }
    .progress-bar {
        transition: width 0.6s ease;
    }
</style>

<div class="bg-light py-5">
    <br><br><br>
    <div class="container">

        <!-- HEADER -->
        <div class="card job-card p-4 mb-4">

            <div class="row align-items-center">

                <!-- LEFT -->
                <div class="col-md-8 d-flex align-items-center">

                    <!-- LOGO -->
                    <div class="me-3 p-2 bg-light rounded-3 shadow-sm">
                        <img src="{{
                            file_exists(public_path('storage/informasi-lowongan/'.$data->foto_lowongan))
                            ? Storage::url('public/informasi-lowongan/'.$data->foto_lowongan)
                            : Storage::url('public/informasi-lowongan/default/default.jpg')
                        }}"
                        style="width:70px;height:70px;object-fit:cover;border-radius:10px;">
                    </div>

                    <!-- TEXT -->
                    <div>
                        <h3 class="mb-1 fw-bold">
                            {{$data->judul_lowongan}}
                        </h3>

                        <p class="mb-1 text-muted fw-medium">
                            {{$data->perusahaan}}
                        </p>

                        <div class="d-flex flex-wrap align-items-center gap-3 text-muted small mt-1">
                            <span><i class="bi bi-geo-alt me-1"></i>{{$data->lokasi}}</span>
                            <span><i class="bi bi-clock me-1"></i>{{date('d M Y', strtotime($data->created_at))}}</span>
                        </div>
                    </div>

                </div>

                <!-- RIGHT -->
                @php
                    $start = \Carbon\Carbon::parse($data->tgl_buka);
                    $end = \Carbon\Carbon::parse($data->tgl_tutup);
                    $now = now();
                @endphp

            <div class="col-md-4 text-md-end mt-4 mt-md-0">
                <!-- SALARY -->
                <div class="mb-2">
                    <small class="text-muted">Gaji</small>
                    <h4 class="text-success fw-bold mb-0">
                        {{ $data->salary }}
                    </h4>
                </div>

                @if($item->level != 3)

                    @if($now < $start)
                        <!-- BELUM DIBUKA -->
                        <button class="btn btn-secondary px-4 py-2 mt-2 shadow-sm" disabled>
                            ⏳ Belum Dibuka
                        </button>

                    @elseif($now > $end)
                        <!-- SUDAH DITUTUP -->
                        <button class="btn btn-danger px-4 py-2 mt-2 shadow-sm" disabled>
                            ❌ Lowongan Ditutup
                        </button>

                    @else
                        <!-- MASIH AKTIF -->
                        <a href="/login"
                           class="btn btn-primary apply-btn px-4 py-2 mt-2 shadow-sm">
                            🚀 Lamar Sekarang
                        </a>

                    @endif

                @endif
            </div>

            </div>

            <!-- DIVIDER -->
            <hr class="my-4" style="opacity:0.1;">

            <!-- BADGE + STATUS -->
            <div class="d-flex flex-wrap justify-content-between align-items-center">

                <!-- BADGE -->
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge-soft">{{$data->jenis_lowongan}}</span>
                    <span class="badge-soft">{{$data->pendidikan}}</span>

                    @if($data->verifikasi == 1)
                        <span class="badge-soft badge-success-soft">
                            <i class="bi bi-patch-check me-1"></i>Terverifikasi
                        </span>
                    @endif
                </div>

                @php
                    $end = \Carbon\Carbon::parse($data->tgl_tutup);
                    $now = now();
                    $sisa = $now->diffInDays($end, false); // bisa negatif
                @endphp

                <div class="mt-2 mt-md-0">
                    @if ($sisa > 0)
                        <span class="badge-soft badge-danger-soft">
                            ⏳ Sisa {{ $sisa }} hari
                        </span>

                    @elseif ($sisa == 0)
                        <span class="badge-soft badge-warning-soft">
                            ⚠️ Hari ini terakhir
                        </span>

                    @else
                        <span class="badge-soft badge-secondary">
                            ❌ Ditutup {{ abs($sisa) }} hari lalu
                        </span>
                    @endif
                </div>

            </div>

        </div>

        <!-- CONTENT -->
        <div class="row">

            <!-- LEFT -->
            <div class="col-lg-8">

                <!-- DESKRIPSI -->
                <div class="card job-card p-4 mb-4">

                    <!-- HEADER -->
                    <div class="d-flex align-items-center mb-3">
                        <div class="me-3" style="width:45px;height:45px;border-radius:12px;background:#eef2ff;
             display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-file-text text-primary fs-5"></i>
                        </div>

                        <div>
                            <h6 class="mb-0 fw-semibold">Deskripsi Pekerjaan</h6>
                            <small class="text-muted">Detail tugas dan tanggung jawab</small>
                        </div>
                    </div>

                    <!-- CONTENT -->
                    <div class="text-muted" style="line-height:1.8;">
                        {!! $data->deskripsi !!}
                    </div>

                </div>


                <!-- SKILL -->
                <div class="card job-card p-4 mb-4">

                    <!-- HEADER -->
                    <div class="d-flex align-items-center mb-3">
                        <div class="me-3" style="width:45px;height:45px;border-radius:12px;background:#f0fdf4;
             display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-stars text-success fs-5"></i>
                        </div>

                        <div>
                            <h6 class="mb-0 fw-semibold">Keterampilan Dibutuhkan</h6>
                            <small class="text-muted">Skill yang harus kamu miliki</small>
                        </div>
                    </div>

                    <!-- TAG SKILL -->
                    <div class="d-flex flex-wrap gap-2">
                        @foreach(explode(',', $data->keterampilan) as $skill)
                        <span class="badge bg-light text-dark border px-3 py-2">
                            {{ trim($skill) }}
                        </span>
                        @endforeach
                    </div>

                </div>


                <!-- PENGALAMAN -->
                <div class="card job-card p-4 mb-4">

                    <!-- HEADER -->
                    <div class="d-flex align-items-center mb-3">
                        <div class="me-3"
                            style="width:45px;height:45px;border-radius:12px;background:#fff7ed;display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-briefcase text-warning fs-5"></i>
                        </div>

                        <div>
                            <h6 class="mb-0 fw-semibold">Pengalaman Dibutuhkan</h6>
                            <small class="text-muted">Kualifikasi pengalaman kerja</small>
                        </div>
                    </div>

                    <!-- CONTENT -->
                    <div class="p-3 rounded-3" style="background:#f8fafc;">
                        <p class="mb-0 fw-medium text-dark">
                            {{$data->pengalaman}}
                        </p>
                    </div>

                </div>

                <!-- INFO TAMBAHAN -->
                <div class="card job-card p-4 mb-4">

                    <!-- HEADER -->
                    <div class="d-flex align-items-center mb-4">
                        <div class="me-3" style="width:45px;height:45px;border-radius:12px;background:#eef2ff;
                             display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-info-circle text-primary fs-5"></i>
                        </div>

                        <div>
                            <h6 class="mb-0 fw-semibold">Informasi Tambahan</h6>
                            <small class="text-muted">Detail lengkap lowongan</small>
                        </div>
                    </div>

                    <!-- GRID INFO -->
                    <div class="row g-3">

                        <!-- BIDANG -->
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 bg-light h-100">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-briefcase text-primary me-2"></i>
                                    <small class="text-muted">Bidang</small>
                                </div>
                                <div class="fw-semibold">{{$data->bidang}}</div>
                            </div>
                        </div>

                        <!-- JURUSAN -->
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 bg-light h-100">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-mortarboard text-success me-2"></i>
                                    <small class="text-muted">Jurusan</small>
                                </div>
                                <div class="fw-semibold">{{$data->jurusan}}</div>
                            </div>
                        </div>

                        <!-- PENDIDIKAN -->
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 bg-light h-100">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-book text-warning me-2"></i>
                                    <small class="text-muted">Pendidikan</small>
                                </div>
                                <div class="fw-semibold">{{$data->pendidikan}}</div>
                            </div>
                        </div>

                        <!-- TANGGAL BUKA -->
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 bg-light h-100">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-calendar-check text-info me-2"></i>
                                    <small class="text-muted">Dibuka</small>
                                </div>
                                <div class="fw-semibold">
                                    {{date('d M Y', strtotime($data->tgl_buka))}}
                                </div>
                            </div>
                        </div>

                        <!-- TANGGAL TUTUP -->
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 bg-light h-100">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-calendar-x text-danger me-2"></i>
                                    <small class="text-muted">Ditutup</small>
                                </div>
                                <div class="fw-semibold">
                                    {{date('d M Y', strtotime($data->tgl_tutup))}}
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

            <!-- RIGHT -->
            <div class="col-lg-4">

                <!-- APPLY BOX -->
                <div class="card job-card p-4 mb-4">

                    <!-- ICON + TITLE -->
                    <div class="d-flex align-items-center mb-3">
                        <div class="me-3"
                            style="width:45px;height:45px;border-radius:12px;background:#eef2ff;display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-hourglass-split text-primary fs-5"></i>
                        </div>

                        <div>
                            <h6 class="mb-0 fw-semibold">Batas Lamaran</h6>
                            <small class="text-muted">Segera daftar sebelum waktu habis</small>
                        </div>
                    </div>

                    <!-- DEADLINE -->
                    @php
                        $sisaHari = now()->diffInDays(\Carbon\Carbon::parse($data->tgl_tutup), false);
                    @endphp

                    <div class="text-center my-3">
                        <h5 class="fw-bold text-danger mb-1">
                            {{ date('d M Y', strtotime($data->tgl_tutup)) }}
                        </h5>

                        <small class="text-muted">
                            @if ($sisaHari > 0)
                                ⏳ Sisa {{ $sisaHari }} hari
                            @elseif ($sisaHari == 0)
                                ⚠️ Hari ini terakhir
                            @else
                                ❌ Sudah ditutup {{ abs($sisaHari) }} hari yang lalu
                            @endif
                        </small>
                    </div>

                    <!-- PROGRESS BAR -->
                    @php
                        $start = \Carbon\Carbon::parse($data->tgl_buka);
                        $end = \Carbon\Carbon::parse($data->tgl_tutup);
                        $now = now();

                        $total = $start->diffInDays($end);
                        $sisa = $now->diffInDays($end, false); // bisa negatif
                        $berjalan = $start->diffInDays($now, false);

                        if ($now < $start) {
                            $progress = 0;
                        } elseif ($now > $end) {
                            $progress = 100;
                        } else {
                            $progress = $total > 0 ? ($berjalan / $total) * 100 : 0;
                        }
                    @endphp
                    <div class="progress" style="height:6px;border-radius:10px;">
                        <div class="progress-bar
                            @if($progress < 50) bg-success
                            @elseif($progress < 80) bg-warning
                            @else bg-danger
                            @endif
                        "
                        role="progressbar"
                        style="width: {{ $progress }}%">
                        </div>
                    </div>

                    <!-- INFO TAMBAHAN -->
                    <div class="mt-3 text-center">
                        <small class="text-muted">
                            @if ($now < $start)
                                ⏳ Lowongan belum dibuka
                            @elseif ($sisa > 0)
                                🔥 Segera berakhir, sisa {{ $sisa }} hari lagi!
                            @elseif ($sisa == 0)
                                ⚠️ Hari ini terakhir!
                            @else
                                ❌ Lowongan sudah ditutup
                            @endif
                        </small>
                    </div>

                </div>

                <div class="card job-card p-4">

                    <!-- HEADER -->
                    <div class="d-flex align-items-center mb-3">

                        <!-- ICON / LOGO -->
                        <div class="me-3" style="width:50px;height:50px;border-radius:14px;background:#f1f5f9;
                             display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-building text-primary fs-4"></i>
                        </div>

                        <!-- TITLE -->
                        <div>
                            <h6 class="mb-0 fw-semibold">Tentang Perusahaan</h6>
                            <small class="text-muted">Informasi pemberi lowongan</small>
                        </div>
                    </div>

                    @if($item->level == 3)

                    <!-- ADMIN -->
                    <div class="text-center py-3">
                        <i class="bi bi-person-badge-fill fs-2 text-secondary mb-2"></i>
                        <p class="text-muted small mb-0">
                            Informasi resmi dari
                        </p>
                        <p class="text-bold">{{$item->name}}</p>
                    </div>

                    @else

                    <!-- COMPANY INFO -->
                    <div class="mb-3">
                        <h5 class="fw-semibold mb-1">{{$item->nama_instansi}}</h5>

                        <p class="text-muted small mb-2" style="line-height:1.6;">
                            {!! \Illuminate\Support\Str::limit(strip_tags($item->deskripsi), 150) !!}
                        </p>
                    </div>

                    <!-- META INFO -->
                    <div class="d-flex justify-content-between text-center border-top pt-3 mb-3">

                        <div>
                            <i class="bi bi-briefcase text-primary"></i>
                            <div class="small text-muted">Perusahaan</div>
                        </div>

                        <div>
                            <i class="bi bi-geo-alt text-danger"></i>
                            <div class="small text-muted">Indonesia</div>
                        </div>

                        <div>
                            <i class="bi bi-patch-check text-success"></i>
                            <div class="small text-muted">Terpercaya</div>
                        </div>

                    </div>

                    <!-- CTA -->
                    <div class="text-center">
                        <a href="/login" class="text-primary fw-semibold small text-decoration-none">
                            Lihat Profil Perusahaan →
                        </a>
                    </div>

                    @endif

                </div>

            </div>
        </div>

    </div>
</div>

@include('halaman-utama/templates/footer')
@endsection
