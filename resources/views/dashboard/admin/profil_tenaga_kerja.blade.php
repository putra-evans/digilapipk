@extends('dashboard/main')

@section('container')
@include('dashboard/templates/header')
@include('dashboard/templates/sidebar')

<main id="main" class="main">

    <div class="pagetitle">
        <h1>Profile</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                <li class="breadcrumb-item active">Profile</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    @if (session('success'))
    <div class="alert alert-primary">
        {{ session('success') }}
    </div>
    @endif

    <section class="section profile">
        <div class="card">
            <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">

                @php
                    $foto = (!empty($data->foto_pencari_kerja) && $data->foto_pencari_kerja !== 'default.jpg')
                        ? Storage::url('public/user/'.$data->foto_pencari_kerja)
                        : Storage::url('public/user/default.jpg');
                @endphp

                {{-- FOTO --}}
                <img src="{{ $foto }}"
                     alt="Profile"
                     class="rounded-circle img-thumbnail shadow"
                     width="150"
                     height="150"
                     style="object-fit: cover;">

                <h4 class="mt-3 mb-0 fw-bold">
                    {{ !empty($data->nama_lengkap) ? $data->nama_lengkap : '-' }}
                </h4>

                <small class="text-muted">
                    {{ !empty($data->keterampilan) ? $data->keterampilan : '-' }}
                </small>

            </div>

            <div class="card-body pt-3">

                {{-- TENTANG --}}
                <h5 class="card-title">Tentang</h5>
                <p class="small fst-italic">
                    {{ !empty($data->tentang) ? $data->tentang : '-' }}
                </p>

                {{-- DETAIL PROFILE --}}
                <h5 class="card-title mt-4">Detail Profile</h5>

                <div class="row mb-2">
                    <div class="col-lg-4 fw-bold">Nama Lengkap</div>
                    <div class="col-lg-8">{{ !empty($data->nama_lengkap) ? $data->nama_lengkap : '-' }}</div>
                </div>

                <div class="row mb-2">
                    <div class="col-lg-4 fw-bold">Alamat</div>
                    <div class="col-lg-8">{{ !empty($data->alamat) ? $data->alamat : '-' }}</div>
                </div>

                <div class="row mb-2">
                    <div class="col-lg-4 fw-bold">Pendidikan</div>
                    <div class="col-lg-8">{{ !empty($data->pendidikan_terakhir) ? $data->pendidikan_terakhir : '-' }}</div>
                </div>

                <div class="row mb-2">
                    <div class="col-lg-4 fw-bold">Jurusan</div>
                    <div class="col-lg-8">{{ !empty($data->jurusan) ? $data->jurusan : '-' }}</div>
                </div>

                <div class="row mb-2">
                    <div class="col-lg-4 fw-bold">Keterampilan</div>
                    <div class="col-lg-8">{{ !empty($data->keterampilan) ? $data->keterampilan : '-' }}</div>
                </div>

                <div class="row mb-2">
                    <div class="col-lg-4 fw-bold">Email</div>
                    <div class="col-lg-8">{{ !empty($data->email_pk) ? $data->email_pk : '-' }}</div>
                </div>

                <div class="row mb-2">
                    <div class="col-lg-4 fw-bold">Level</div>
                    <div class="col-lg-8">
                        {{ $data->level == 2 ? 'Tenaga Kerja' : ($data->level == 3 ? 'Pemangku Kepentingan' : '-') }}
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-lg-4 fw-bold">No. Handphone</div>
                    <div class="col-lg-8">{{ !empty($data->no_hp) ? $data->no_hp : '-' }}</div>
                </div>

                <div class="row mb-2">
                    <div class="col-lg-4 fw-bold">Status Bekerja</div>
                    <div class="col-lg-8">{{ !empty($data->status_bekerja) ? $data->status_bekerja : '-' }}</div>
                </div>

                @if($data->status_bekerja === 'Sudah Bekerja')
                <div class="row mb-2">
                    <div class="col-lg-4 fw-bold">Tempat Bekerja</div>
                    <div class="col-lg-8">{{ !empty($data->tempat_kerja) ? $data->tempat_kerja : '-' }}</div>
                </div>
                @endif

                {{-- BUTTON --}}
                <div class="mt-4 d-flex gap-2">
                    @if(in_array(Auth::user()->level, [1,2]))
                        <button class="btn btn-primary"
                                data-bs-toggle="modal"
                                data-bs-target="#edit-tk{{ $data->id }}">
                            Edit
                        </button>
                    @endif

                    <a href="/home" class="btn btn-secondary">Kembali</a>
                </div>

            </div>
        </div>
    </section>

</main><!-- End #main -->

@include('dashboard/templates/footer')
@endsection
